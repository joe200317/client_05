<?php

namespace App\View\Components;

use App\Support\BlogCategoryTheme;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class BlogCover extends Component
{
    public string $themeKey;

    public string $themeLabel;

    public function __construct(
        public ?string $imageUrl = null,
        public ?string $title = null,
        public ?string $category = null,
        public string $size = 'default',
    ) {
        $theme = BlogCategoryTheme::resolve($category);
        $this->themeKey = $theme['key'];
        $this->themeLabel = $theme['label'];
    }

    public function render(): View|Closure|string
    {
        return view('components.blog-cover');
    }
}
