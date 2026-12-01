<?php

namespace App\Support;

class BlogCategoryTheme
{
    /**
     * @return array{key: string, label: string, description: string}
     */
    public static function resolve(?string $category): array
    {
        $normalized = strtolower(trim((string) $category));

        return match (true) {
            str_contains($normalized, 'mindfulness'), str_contains($normalized, 'meditation') => [
                'key' => 'mind',
                'label' => 'Mind',
                'description' => 'Calm the mind, deepen presence and build a steady meditation practice.',
            ],
            str_contains($normalized, 'emotional') => [
                'key' => 'heart',
                'label' => 'Heart',
                'description' => 'Understand emotions, build resilience and create healthier inner patterns.',
            ],
            str_contains($normalized, 'health'), str_contains($normalized, 'holistic') => [
                'key' => 'vitality',
                'label' => 'Vitality',
                'description' => 'Nurture body and mind with balanced, holistic living habits.',
            ],
            str_contains($normalized, 'wealth'), str_contains($normalized, 'financial') => [
                'key' => 'abundance',
                'label' => 'Abundance',
                'description' => 'Shape a healthier relationship with money, value and abundance.',
            ],
            str_contains($normalized, 'career'), str_contains($normalized, 'personal development') => [
                'key' => 'path',
                'label' => 'Path',
                'description' => 'Grow professionally while staying aligned with your inner purpose.',
            ],
            str_contains($normalized, 'relationship'), str_contains($normalized, 'communication') => [
                'key' => 'connect',
                'label' => 'Connect',
                'description' => 'Communicate with clarity, empathy and deeper human connection.',
            ],
            str_contains($normalized, 'karma'), str_contains($normalized, 'spiritual'), str_contains($normalized, 'destiny') => [
                'key' => 'spirit',
                'label' => 'Spirit',
                'description' => 'Explore destiny, awareness and the quiet wisdom of conscious living.',
            ],
            str_contains($normalized, 'transformation') => [
                'key' => 'growth',
                'label' => 'Growth',
                'description' => 'Practical steps that support lasting change in everyday life.',
            ],
            default => [
                'key' => 'journal',
                'label' => 'Journal',
                'description' => 'Practical wisdom to support growth, awareness and conscious living.',
            ],
        };
    }
}
