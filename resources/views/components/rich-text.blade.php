@props(['text' => null])
{{--
    Renders admin-written text as safe Markdown: raw HTML is stripped and unsafe links
    (javascript:, data:) are removed. Plain text with blank lines becomes paragraphs.
--}}
@if (filled($text))
    <div {{ $attributes->merge(['class' => 'prose-dw']) }}>
        {!! Str::markdown($text, ['html_input' => 'strip', 'allow_unsafe_links' => false, 'max_nesting_level' => 10]) !!}
    </div>
@endif
