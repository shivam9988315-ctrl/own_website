<x-frontend-layout :meta-title="$post->meta_title ?? $post->title ?? 'WebNova Insights'" :meta-description="$post->meta_description ?? null">
    <a href="{{ route('blog') }}" class="text-sm text-indigo-600 transition hover:text-indigo-500">Back to blog</a>
    <h1 class="my-4 text-4xl font-semibold text-slate-900 lg:text-5xl">{{ $post->title ?? 'WebNova Insights: Practical Digital Growth Strategies' }}</h1>
    <article class="rounded-3xl border border-slate-200 bg-white p-8">
        <div class="prose max-w-none prose-slate">{!! $post->content ?? '<p>At WebNova Technologies, we share practical insights that help businesses build better digital products and stronger online experiences.</p><h3>What we focus on</h3><ul><li>Web performance and SEO best practices</li><li>eCommerce growth and user experience improvements</li><li>Custom application planning and delivery strategies</li></ul><p>Follow our blog for actionable ideas your team can apply immediately.</p>' !!}</div>
    </article>
</x-frontend-layout>
