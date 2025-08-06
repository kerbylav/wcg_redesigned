<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class LikeButton extends Component
{
    public $likeable;

    public $likeableType;

    public $likeableId;

    public $initialLikesCount;

    public $showBookmark;

    public $size;

    public $variant;

    // Component state
    public $likesCount;

    public $isLiked = false;

    public $isBookmarked = false;

    public $showTooltip = false;

    public $animationClass = '';

    public function mount($likeable = null, $likeableType = 'post', $likeableId = null, $initialLikesCount = 0, $showBookmark = true, $size = 'md', $variant = 'default')
    {
        $this->likeable = $likeable;
        $this->likeableType = $likeableType;
        $this->likeableId = $likeableId ?: ($likeable ? $likeable['id'] ?? null : null);
        $this->initialLikesCount = $initialLikesCount ?: ($likeable ? $likeable['likes_count'] ?? 0 : 0);
        $this->showBookmark = $showBookmark;
        $this->size = $size;
        $this->variant = $variant;

        $this->likesCount = $this->initialLikesCount;

        if (Auth::check()) {
            // In a real app, check if user has liked/bookmarked this item
            // $this->isLiked = $this->checkIfUserLiked();
            // $this->isBookmarked = $this->checkIfUserBookmarked();

            // Mock data for demo
            $this->isLiked = false;
            $this->isBookmarked = false;
        }
    }

    public function toggleLike()
    {
        if (! Auth::check()) {
            $this->dispatch('auth-required', message: 'Необходимо войти в систему для оценки произведений');

            return;
        }

        try {
            if ($this->isLiked) {
                $this->unlikeItem();
            } else {
                $this->likeItem();
            }

            // Trigger animation
            $this->animationClass = 'animate-bounce';
            $this->dispatch('like-toggled', [
                'likeable_type' => $this->likeableType,
                'likeable_id' => $this->likeableId,
                'is_liked' => $this->isLiked,
                'likes_count' => $this->likesCount,
            ]);

            // Remove animation class after animation completes
            $this->js('setTimeout(() => { $wire.set("animationClass", "") }, 300)');

        } catch (\Exception $e) {
            $this->dispatch('notification', [
                'type' => 'error',
                'message' => 'Произошла ошибка при оценке произведения',
            ]);
        }
    }

    public function toggleBookmark()
    {
        if (! Auth::check()) {
            $this->dispatch('auth-required', message: 'Необходимо войти в систему для сохранения в избранное');

            return;
        }

        try {
            if ($this->isBookmarked) {
                $this->unbookmarkItem();
            } else {
                $this->bookmarkItem();
            }

            // Trigger animation
            $this->animationClass = 'animate-pulse';
            $this->dispatch('bookmark-toggled', [
                'likeable_type' => $this->likeableType,
                'likeable_id' => $this->likeableId,
                'is_bookmarked' => $this->isBookmarked,
            ]);

            // Remove animation class after animation completes
            $this->js('setTimeout(() => { $wire.set("animationClass", "") }, 300)');

        } catch (\Exception $e) {
            $this->dispatch('notification', [
                'type' => 'error',
                'message' => 'Произошла ошибка при сохранении в избранное',
            ]);
        }
    }

    protected function likeItem()
    {
        // Mock implementation - replace with actual database logic
        $this->isLiked = true;
        $this->likesCount++;

        // TODO: Implement actual like logic
        // Like::create([
        //     'user_id' => Auth::id(),
        //     'likeable_type' => $this->likeableType,
        //     'likeable_id' => $this->likeableId,
        // ]);
    }

    protected function unlikeItem()
    {
        // Mock implementation - replace with actual database logic
        $this->isLiked = false;
        $this->likesCount = max(0, $this->likesCount - 1);

        // TODO: Implement actual unlike logic
        // Like::where([
        //     'user_id' => Auth::id(),
        //     'likeable_type' => $this->likeableType,
        //     'likeable_id' => $this->likeableId,
        // ])->delete();
    }

    protected function bookmarkItem()
    {
        // Mock implementation - replace with actual database logic
        $this->isBookmarked = true;

        // TODO: Implement actual bookmark logic
        // Bookmark::create([
        //     'user_id' => Auth::id(),
        //     'bookmarkable_type' => $this->likeableType,
        //     'bookmarkable_id' => $this->likeableId,
        // ]);
    }

    protected function unbookmarkItem()
    {
        // Mock implementation - replace with actual database logic
        $this->isBookmarked = false;

        // TODO: Implement actual unbookmark logic
        // Bookmark::where([
        //     'user_id' => Auth::id(),
        //     'bookmarkable_type' => $this->likeableType,
        //     'bookmarkable_id' => $this->likeableId,
        // ])->delete();
    }

    public function getLikeButtonClass()
    {
        $sizeClasses = [
            'sm' => 'p-1.5',
            'md' => 'p-2',
            'lg' => 'p-3',
        ];

        $baseClass = 'inline-flex items-center justify-center rounded-lg transition-all duration-200 '.($sizeClasses[$this->size] ?? $sizeClasses['md']);

        if ($this->isLiked) {
            return $baseClass.' text-error-600 dark:text-error-400 bg-error-50 dark:bg-error-900/20 hover:bg-error-100 dark:hover:bg-error-900/30';
        }

        return $baseClass.' text-ink-500 dark:text-parchment-400 hover:text-error-600 dark:hover:text-error-400 hover:bg-error-50 dark:hover:bg-error-900/20';
    }

    public function getBookmarkButtonClass()
    {
        $sizeClasses = [
            'sm' => 'p-1.5',
            'md' => 'p-2',
            'lg' => 'p-3',
        ];

        $baseClass = 'inline-flex items-center justify-center rounded-lg transition-all duration-200 '.($sizeClasses[$this->size] ?? $sizeClasses['md']);

        if ($this->isBookmarked) {
            return $baseClass.' text-manuscript-600 dark:text-manuscript-400 bg-manuscript-50 dark:bg-manuscript-900/20 hover:bg-manuscript-100 dark:hover:bg-manuscript-900/30';
        }

        return $baseClass.' text-ink-500 dark:text-parchment-400 hover:text-manuscript-600 dark:hover:text-manuscript-400 hover:bg-manuscript-50 dark:hover:bg-manuscript-900/20';
    }

    public function getIconSize()
    {
        $sizes = [
            'sm' => 'w-4 h-4',
            'md' => 'w-5 h-5',
            'lg' => 'w-6 h-6',
        ];

        return $sizes[$this->size] ?? $sizes['md'];
    }

    public function showLikeTooltip()
    {
        $this->showTooltip = 'like';
    }

    public function showBookmarkTooltip()
    {
        $this->showTooltip = 'bookmark';
    }

    public function hideTooltip()
    {
        $this->showTooltip = false;
    }

    public function render()
    {
        return view('livewire.like-button');
    }
}
