<?php

namespace Database\Seeders;

use App\Models\CommunityPost;
use App\Models\PostComment;
use App\Models\PostLike;
use App\Models\Token;
use App\Models\User;
use Illuminate\Database\Seeder;

class CommunityPostSeeder extends Seeder
{
    public function run(): void
    {
        if (CommunityPost::count() > 0) {
            return;
        }

        $creator = User::where('email', 'demo@moonlaunchpad.io')->first() ?? User::first();
        $investor = User::where('email', 'alex@moonlaunchpad.io')->first() ?? $creator;
        if (! $creator) {
            return;
        }

        $luna = Token::where('slug', 'lunar-ai-protocol')->first();
        $orbit = Token::where('slug', 'orbit-dex')->first();
        $ncat = Token::where('slug', 'nova-cat')->first();

        $posts = [
            [
                'user_id' => $creator->id,
                'token_id' => $luna?->id,
                'category' => 'announcement',
                'title' => 'Welcome to MoonPad Community Hub!',
                'content' => "Share your token launches, development milestones, liquidity locks, alpha threads, or daily builder updates right here.\n\nPro tip: tag your token when posting so investors can jump straight into your launch pool and inspect the live Solidity contract.",
                'likes_count' => 14,
                'is_pinned' => true,
            ],
            [
                'user_id' => $creator->id,
                'token_id' => $luna?->id,
                'category' => 'milestone',
                'title' => 'Lunar AI Protocol crossed 78% of Hard Cap!',
                'content' => "Huge shoutout to 186 early backers on Base! Our presale just passed 94.5 ETH raised with LP locked for 365 days.\n\nNext up: public dashboard analytics rollout and community governance vote on staking rewards.",
                'likes_count' => 23,
                'is_pinned' => false,
            ],
            [
                'user_id' => $investor->id,
                'token_id' => $orbit?->id,
                'category' => 'alpha',
                'title' => 'Why fixed-supply + zero-tax contracts win long term',
                'content' => "Been scanning dozens of new launches this week. The ones holding strong volume — like Orbit DEX — keep Solidity contracts dead simple: non-mintable, 0% tax, transparent tokenomics, and multi-year LP locks.\n\nWhat's your #1 green flag before joining a presale?",
                'likes_count' => 19,
                'is_pinned' => false,
            ],
            [
                'user_id' => $investor->id,
                'token_id' => $ncat?->id,
                'category' => 'discussion',
                'title' => 'Bonding curve vs Classic Presale — which do you prefer?',
                'content' => "Watching Nova Cat fly on BSC bonding curve right now! Do builders here prefer gradual bonding curve discovery or classic soft/hard cap presales with fixed listing rates? Drop your thoughts below.",
                'likes_count' => 11,
                'is_pinned' => false,
            ],
        ];

        foreach ($posts as $idx => $data) {
            $post = CommunityPost::create(array_merge($data, [
                'created_at' => now()->subHours(($idx + 1) * 5),
                'updated_at' => now()->subHours(($idx + 1) * 5),
            ]));

            PostLike::firstOrCreate([
                'post_id' => $post->id,
                'user_id' => $idx % 2 === 0 ? $investor->id : $creator->id,
            ]);

            $commentAuthor = $post->user_id === $creator->id ? $investor : $creator;
            $commentText = match ($idx) {
                0 => 'Love the new light-blue & gold design! Super clean for showcasing launches.',
                1 => 'Congrats team! Watching the final stretch closely.',
                2 => 'Locked liquidity + clear vesting schedule are my top two checks every time.',
                default => 'Bonding curves feel fairer for meme/community tokens, presales shine for utility projects.',
            };

            PostComment::create([
                'post_id' => $post->id,
                'user_id' => $commentAuthor->id,
                'body' => $commentText,
                'created_at' => now()->subHours(($idx + 1) * 2),
                'updated_at' => now()->subHours(($idx + 1) * 2),
            ]);
            $post->update(['comments_count' => 1]);
        }
    }
}
