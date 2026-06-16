@props([
    'type' => 'Organization',
    'name' => 'MA-Fitness Gym',
    'description' => 'Transform your body, transform your life. Join MA-Fitness Gym for AI-powered training, smart nutrition, and expert guidance.',
    'url' => url('/'),
    'telephone' => '+256 705 635950',
    'email' => 'info@mafitnessug.com',
    'address' => 'Kajjansi Mall, Entebbe Road',
])

<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@type": "{{ $type }}",
    "name": "{{ $name }}",
    "description": "{{ $description }}",
    "url": "{{ $url }}",
    @if ($telephone)"telephone": "{{ $telephone }}",@endif
    @if ($email)"email": "{{ $email }}",@endif
    @if ($address)"address": {
        "@type": "PostalAddress",
        "streetAddress": "{{ $address }}"
    },@endif
    "sameAs": [
        "#",
        "#",
        "#"
    ]
}
</script>
