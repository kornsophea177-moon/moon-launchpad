<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\CommunityPost;
use App\Models\PostComment;
use App\Models\PostLike;
use App\Models\Token;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class CommunityPostController extends Controller
{
    public const CATEGORIES = ['update', 'launch', 'alpha', 'milestone', 'discussion', 'announcement'];

    public function index(Request $request): Response
    {
        $userId = $request->user()?->id;

        $query = CommunityPost::with([
            'user:id,name,wallet_address,role',
            'token:id,name,symbol,slug,logo_gradient,logo_url,status',
            'comments' => fn ($q) => $q->with('user:id,name,role')->latest()->take(20),
        ])->orderByDesc('is_pinned')->latest();

        if ($category = $request->input('category')) {
            if (in_array($category, self::CATEGORIES, true)) {
                $query->where('category', $category);
            }
        }

        if ($search = trim((string) $request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($tokenSlug = $request->input('token')) {
            $token = Token::where('slug', $tokenSlug)->first();
            if ($token) {
                $query->where('token_id', $token->id);
            }
        }

        $posts = $query->paginate(10)->withQueryString();

        $likedIds = [];
        if ($userId) {
            $likedIds = PostLike::where('user_id', $userId)
                ->whereIn('post_id', $posts->pluck('id'))
                ->pluck('post_id')
                ->all();
        }

        $posts->getCollection()->transform(function (CommunityPost $post) use ($likedIds) {
            $post->setAttribute('is_liked', in_array($post->id, $likedIds, true));
            $post->setRelation('comments', $post->comments->reverse()->values());
            return $post;
        });

        $categoryCounts = CommunityPost::select('category', DB::raw('COUNT(*) as total'))
            ->groupBy('category')
            ->pluck('total', 'category');

        $tokens = Token::orderByDesc('market_cap_usd')
            ->take(20)
            ->get(['id', 'name', 'symbol', 'slug', 'logo_gradient', 'logo_url', 'status']);

        $stats = [
            'total_posts' => CommunityPost::count(),
            'total_comments' => PostComment::count(),
            'total_likes' => (int) CommunityPost::sum('likes_count'),
            'active_authors' => CommunityPost::distinct('user_id')->count('user_id'),
        ];

        return Inertia::render('Community/Index', [
            'posts' => $posts,
            'tokens' => $tokens,
            'categoryCounts' => $categoryCounts,
            'stats' => $stats,
            'filters' => [
                'category' => $request->input('category', ''),
                'search' => $request->input('search', ''),
                'token' => $request->input('token', ''),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'in:'.implode(',', self::CATEGORIES)],
            'title' => ['nullable', 'string', 'max:140'],
            'content' => ['required', 'string', 'min:2', 'max:4000'],
            'token_id' => ['nullable', 'exists:tokens,id'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);

        $imageUrl = null;
        if ($request->hasFile('image')) {
            $imageUrl = '/storage/'.$request->file('image')->store('community/posts', 'public');
        }

        $post = CommunityPost::create([
            'user_id' => $request->user()->id,
            'token_id' => $validated['token_id'] ?? null,
            'category' => $validated['category'],
            'title' => $validated['title'] ?: null,
            'content' => $validated['content'],
            'image_url' => $imageUrl,
        ]);

        if ($post->token_id) {
            ActivityLog::create([
                'token_id' => $post->token_id,
                'user_id' => $request->user()->id,
                'event_type' => 'community_post',
                'title' => $post->title ?: 'New community '.$post->category,
                'description' => mb_strimwidth($post->content, 0, 140, '...'),
            ]);
        }

        return back()->with('success', 'Your post is live in the MoonPad community!');
    }

    public function toggleLike(Request $request, CommunityPost $post): RedirectResponse
    {
        $userId = $request->user()->id;

        DB::transaction(function () use ($post, $userId) {
            $existing = PostLike::where('post_id', $post->id)
                ->where('user_id', $userId)
                ->first();

            if ($existing) {
                $existing->delete();
                $post->decrement('likes_count');
            } else {
                PostLike::create([
                    'post_id' => $post->id,
                    'user_id' => $userId,
                ]);
                $post->increment('likes_count');
            }
        });

        return back();
    }

    public function storeComment(Request $request, CommunityPost $post): RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'min:1', 'max:1000'],
        ]);

        DB::transaction(function () use ($request, $post, $validated) {
            PostComment::create([
                'post_id' => $post->id,
                'user_id' => $request->user()->id,
                'body' => $validated['body'],
            ]);
            $post->increment('comments_count');
        });

        return back()->with('success', 'Comment posted!');
    }

    public function destroy(Request $request, CommunityPost $post): RedirectResponse
    {
        if ($post->user_id !== $request->user()->id && $request->user()->role !== 'admin') {
            abort(403, 'You can only delete your own posts.');
        }

        if ($post->image_url && str_starts_with($post->image_url, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $post->image_url));
        }

        $post->delete();

        return back()->with('info', 'Post removed.');
    }

    public function destroyComment(Request $request, PostComment $comment): RedirectResponse
    {
        if ($comment->user_id !== $request->user()->id && $request->user()->role !== 'admin') {
            abort(403);
        }

        $post = $comment->post;
        $comment->delete();
        if ($post && $post->comments_count > 0) {
            $post->decrement('comments_count');
        }

        return back()->with('info', 'Comment removed.');
    }
}
