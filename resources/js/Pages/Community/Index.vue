<script setup>
import { computed, ref } from 'vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { Heart, MessageCircle, ImagePlus, Send, Trash2, Sparkles, Search, Pin } from 'lucide-vue-next';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    posts: { type: Object, required: true },
    tokens: { type: Array, default: () => [] },
    categoryCounts: { type: Object, default: () => ({}) },
    stats: { type: Object, default: () => ({}) },
    filters: { type: Object, default: () => ({}) },
});

const page = usePage();
const user = computed(() => page.props.auth?.user);
const categories = [
    { value: '', label: 'For you' },
    { value: 'update', label: 'Updates' },
    { value: 'launch', label: 'Launches' },
    { value: 'alpha', label: 'Alpha' },
    { value: 'milestone', label: 'Milestones' },
    { value: 'discussion', label: 'Discussions' },
    { value: 'announcement', label: 'Announcements' },
];
const composer = useForm({ category: 'update', content: '', token_id: '', image: null });
const commentForms = ref({});
const search = ref(props.filters.search || '');

function filter(category = props.filters.category || '') {
    router.get('/community', { category: category || undefined, search: search.value || undefined, token: props.filters.token || undefined }, { preserveState: true, preserveScroll: true, replace: true });
}

function submitPost() {
    composer.post('/community', {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => composer.reset(),
    });
}

function toggleLike(post) {
    if (!user.value) return router.visit('/login');
    router.post(`/community/${post.id}/like`, {}, { preserveScroll: true });
}

function commentForm(postId) {
    if (!commentForms.value[postId]) commentForms.value[postId] = useForm({ body: '' });
    return commentForms.value[postId];
}

function submitComment(post) {
    const form = commentForm(post.id);
    form.post(`/community/${post.id}/comments`, { preserveScroll: true, onSuccess: () => form.reset() });
}

function removePost(post) {
    if (window.confirm('Delete this post?')) router.delete(`/community/${post.id}`, { preserveScroll: true });
}

function formatDate(value) {
    const date = new Date(value);
    return new Intl.DateTimeFormat(undefined, { dateStyle: 'medium', timeStyle: 'short' }).format(date);
}
</script>

<template>
    <AppLayout>
        <Head title="Community" />
        <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="mb-7 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-moon-cyan">MoonPad social</p>
                    <h1 class="mt-1 font-display text-3xl font-bold text-white sm:text-4xl">Community feed</h1>
                    <p class="mt-2 text-sm text-slate-400">Share what you’re building, celebrate launches, and talk tokens.</p>
                </div>
                <div class="flex gap-4 text-xs text-slate-400">
                    <span><strong class="text-white">{{ stats.total_posts || 0 }}</strong> posts</span>
                    <span><strong class="text-white">{{ stats.active_authors || 0 }}</strong> authors</span>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_280px]">
                <section class="min-w-0">
                    <form v-if="user" @submit.prevent="submitPost" class="glass-card mb-5 p-4 sm:p-5">
                        <div class="flex gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-moon-gradient font-bold text-white">
                                {{ user.name.charAt(0).toUpperCase() }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <label for="post-content" class="sr-only">Share an activity</label>
                                <textarea id="post-content" v-model="composer.content" rows="3" maxlength="4000" class="input-field resize-y !border-transparent !bg-transparent !px-1 !py-1 text-base focus:!border-sky-400" placeholder="What are you building or thinking about?" />
                                <p v-if="composer.errors.content" class="mt-1 text-xs text-rose-500">{{ composer.errors.content }}</p>
                                <div class="mt-3 grid gap-2 sm:grid-cols-[1fr_auto_auto]">
                                    <select v-model="composer.token_id" class="input-field !py-2" aria-label="Related token">
                                        <option value="">No token attached</option>
                                        <option v-for="token in tokens" :key="token.id" :value="token.id">{{ token.name }} ({{ token.symbol }})</option>
                                    </select>
                                    <select v-model="composer.category" class="input-field !py-2" aria-label="Post category">
                                        <option v-for="item in categories.slice(1)" :key="item.value" :value="item.value">{{ item.label }}</option>
                                    </select>
                                    <label class="btn-secondary !cursor-pointer !px-3 !py-2" title="Attach an image">
                                        <ImagePlus class="h-4 w-4 text-moon-cyan" />
                                        <span class="sr-only">Attach image</span>
                                        <input class="sr-only" type="file" accept="image/*" @change="composer.image = $event.target.files[0] || null" />
                                    </label>
                                </div>
                                <p v-if="composer.errors.image" class="mt-1 text-xs text-rose-500">{{ composer.errors.image }}</p>
                                <div class="mt-3 flex items-center justify-between gap-3 border-t border-white/[0.08] pt-3">
                                    <span class="truncate text-xs text-slate-400">{{ composer.image?.name || 'Post up to 4,000 characters' }}</span>
                                    <button type="submit" class="btn-primary !px-4 !py-2" :disabled="composer.processing || !composer.content.trim()">
                                        <Send class="h-4 w-4" /> Post
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                    <div v-else class="glass-card mb-5 flex items-center justify-between gap-4 p-4">
                        <p class="text-sm text-slate-300">Join the conversation and share an update.</p>
                        <Link href="/login" class="btn-primary !px-4 !py-2">Sign in to post</Link>
                    </div>

                    <div class="mb-4 flex gap-2 overflow-x-auto pb-1">
                        <button v-for="item in categories" :key="item.value" @click="filter(item.value)" :class="['shrink-0 rounded-full border px-3.5 py-2 text-xs font-semibold transition', (filters.category || '') === item.value ? 'border-sky-400 bg-sky-500 text-white' : 'border-white/10 bg-white/[0.04] text-slate-300 hover:border-sky-400/50']">
                            {{ item.label }}
                        </button>
                    </div>

                    <div v-if="posts.data.length" class="space-y-4">
                        <article v-for="post in posts.data" :key="post.id" class="glass-card p-4 sm:p-5">
                            <div class="flex items-start gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-sky-500/15 font-bold text-sky-600 dark:text-sky-300">{{ post.user.name.charAt(0).toUpperCase() }}</div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                                        <span class="font-semibold text-white">{{ post.user.name }}</span>
                                        <span class="badge-gold !px-2 !py-0.5">{{ post.category }}</span>
                                        <span v-if="post.is_pinned" class="inline-flex items-center gap-1 text-xs text-moon-cyan"><Pin class="h-3 w-3" />Pinned</span>
                                        <time class="text-xs text-slate-400" :datetime="post.created_at">{{ formatDate(post.created_at) }}</time>
                                        <button v-if="user && (user.id === post.user_id || user.role === 'admin')" @click="removePost(post)" class="ml-auto rounded-lg p-1.5 text-slate-400 hover:bg-rose-500/10 hover:text-rose-500" aria-label="Delete post"><Trash2 class="h-4 w-4" /></button>
                                    </div>
                                    <p class="mt-3 whitespace-pre-wrap break-words text-sm leading-6 text-slate-200">{{ post.content }}</p>
                                    <Link v-if="post.token" :href="`/tokens/${post.token.slug}`" class="mt-3 inline-flex items-center gap-2 rounded-xl border border-sky-400/20 bg-sky-500/10 px-3 py-2 text-xs font-semibold text-sky-700 dark:text-sky-200">
                                        <Sparkles class="h-3.5 w-3.5" /> {{ post.token.name }} · ${{ post.token.symbol }}
                                    </Link>
                                    <img v-if="post.image_url" :src="post.image_url" alt="Post attachment" class="mt-4 max-h-[480px] w-full rounded-xl border border-white/10 object-cover" />
                                    <div class="mt-4 flex items-center gap-5 border-t border-white/[0.08] pt-3">
                                        <button @click="toggleLike(post)" :class="['inline-flex items-center gap-1.5 text-xs transition', post.is_liked ? 'text-rose-500' : 'text-slate-400 hover:text-rose-500']" :aria-label="post.is_liked ? 'Unlike post' : 'Like post'"><Heart class="h-4 w-4" :class="{ 'fill-current': post.is_liked }" />{{ post.likes_count }}</button>
                                        <span class="inline-flex items-center gap-1.5 text-xs text-slate-400"><MessageCircle class="h-4 w-4" />{{ post.comments_count }}</span>
                                    </div>
                                    <div v-if="post.comments?.length" class="mt-3 space-y-2 border-l-2 border-sky-400/20 pl-3">
                                        <div v-for="comment in post.comments" :key="comment.id" class="text-xs leading-5"><span class="font-semibold text-slate-200">{{ comment.user.name }}</span><span class="ml-2 text-slate-400">{{ comment.body }}</span></div>
                                    </div>
                                    <form v-if="user" @submit.prevent="submitComment(post)" class="mt-3 flex gap-2">
                                        <input v-model="commentForm(post.id).body" class="input-field !py-2" maxlength="1000" :aria-label="`Comment on ${post.user.name}'s post`" placeholder="Write a reply..." />
                                        <button class="btn-secondary !px-3 !py-2" :disabled="commentForm(post.id).processing || !commentForm(post.id).body.trim()" aria-label="Send reply"><Send class="h-4 w-4" /></button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    </div>
                    <div v-else class="glass-card p-10 text-center">
                        <MessageCircle class="mx-auto h-9 w-9 text-moon-cyan" />
                        <h2 class="mt-3 font-display text-lg font-semibold text-white">Nothing here yet</h2>
                        <p class="mt-1 text-sm text-slate-400">Be the first to share an update with the community.</p>
                    </div>
                    <nav v-if="posts.links?.length > 3" class="mt-6 flex flex-wrap justify-center gap-2" aria-label="Feed pages">
                        <Link v-for="(link, index) in posts.links" :key="index" :href="link.url || '#'" preserve-scroll :class="['rounded-lg border px-3 py-2 text-xs', link.active ? 'border-sky-500 bg-sky-500 text-white' : 'border-white/10 text-slate-300', !link.url && 'pointer-events-none opacity-40']" v-html="link.label" />
                    </nav>
                </section>

                <aside class="space-y-4">
                    <form @submit.prevent="filter(filters.category || '')" class="glass-card flex gap-2 p-3">
                        <Search class="mt-2 h-4 w-4 shrink-0 text-slate-400" />
                        <input v-model="search" class="min-w-0 flex-1 bg-transparent text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none dark:text-slate-100" placeholder="Search the feed" aria-label="Search the feed" />
                        <button class="btn-secondary !px-3 !py-1.5">Go</button>
                    </form>
                    <div class="glass-card p-4">
                        <h2 class="font-display font-semibold text-white">Community pulse</h2>
                        <div class="mt-4 grid grid-cols-2 gap-3 text-center">
                            <div class="rounded-xl bg-white/[0.04] p-3"><p class="text-xl font-bold text-white">{{ stats.total_likes || 0 }}</p><p class="mt-1 text-[11px] text-slate-400">Likes</p></div>
                            <div class="rounded-xl bg-white/[0.04] p-3"><p class="text-xl font-bold text-white">{{ stats.total_comments || 0 }}</p><p class="mt-1 text-[11px] text-slate-400">Replies</p></div>
                        </div>
                        <div class="mt-4 flex items-center gap-2 text-xs text-slate-400"><Sparkles class="h-4 w-4 text-gold-500" /> Builders make this community.</div>
                    </div>
                    <div class="glass-card p-4">
                        <h2 class="font-display font-semibold text-white">Popular tokens</h2>
                        <div v-if="tokens.length" class="mt-3 divide-y divide-white/[0.08]">
                            <Link v-for="token in tokens.slice(0, 5)" :key="token.id" :href="`/tokens/${token.slug}`" class="flex items-center justify-between gap-3 py-3 first:pt-1">
                                <span class="truncate text-sm font-medium text-slate-200">{{ token.name }}</span><span class="text-xs text-slate-400">{{ token.symbol }}</span>
                            </Link>
                        </div>
                        <p v-else class="mt-3 text-xs text-slate-400">Token launches will show here.</p>
                    </div>
                </aside>
            </div>
        </div>
    </AppLayout>
</template>
