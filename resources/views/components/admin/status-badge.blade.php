@props(['on' => false, 'onLabel' => 'Published', 'offLabel' => 'Draft'])
<span @class(['badge', 'border-success/40 text-success' => $on, 'border-line text-silver' => ! $on])>
    <span @class(['size-1.5 rounded-full', 'bg-success' => $on, 'bg-silver' => ! $on])></span>{{ $on ? $onLabel : $offLabel }}
</span>
