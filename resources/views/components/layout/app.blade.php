@props(['title' => 'Admin Panel', 'heading' => 'Admin Panel'])

@include('layout.app', [
    'title' => $title,
    'heading' => $heading,
    'slot' => $slot,
])
