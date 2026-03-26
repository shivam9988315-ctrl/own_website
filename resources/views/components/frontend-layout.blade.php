@props(['metaTitle' => null, 'metaDescription' => null, 'metaKeywords' => null, 'ogTitle' => null, 'ogDescription' => null])
@include('layouts.frontend', ['metaTitle' => $metaTitle, 'metaDescription' => $metaDescription, 'metaKeywords' => $metaKeywords, 'ogTitle' => $ogTitle, 'ogDescription' => $ogDescription, 'slot' => $slot])
