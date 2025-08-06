<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class VotingButton extends Component
{
    // Props
    public $votableType;

    public $votableId;

    public $authorId;

    public $initialRating;

    public $initialVoteCount;

    public $maxRating;

    public $showAverage;

    public $size;

    public $allowOwnVoting;

    // State
    public $userRating = 0;

    public $averageRating = 0;

    public $totalVotes = 0;

    public $isVoting = false;

    public $canVote = false;

    public function mount(
        $votableType = 'submission',
        $votableId = null,
        $authorId = null,
        $initialRating = 0,
        $initialVoteCount = 0,
        $maxRating = 5,
        $showAverage = true,
        $size = 'md',
        $allowOwnVoting = false
    ) {
        $this->votableType = $votableType;
        $this->votableId = $votableId;
        $this->authorId = $authorId;
        $this->initialRating = $initialRating;
        $this->initialVoteCount = $initialVoteCount;
        $this->maxRating = $maxRating;
        $this->showAverage = $showAverage;
        $this->size = $size;
        $this->allowOwnVoting = $allowOwnVoting;

        $this->averageRating = $initialRating;
        $this->totalVotes = $initialVoteCount;

        $this->checkVotingPermissions();
        $this->loadUserRating();
    }

    protected function checkVotingPermissions()
    {
        if (! Auth::check()) {
            $this->canVote = false;

            return;
        }

        // Check if user can vote on their own submission
        if (! $this->allowOwnVoting && $this->authorId && Auth::id() == $this->authorId) {
            $this->canVote = false;

            return;
        }

        $this->canVote = true;
    }

    protected function loadUserRating()
    {
        if (! Auth::check()) {
            return;
        }

        // TODO: Load user's existing rating from database
        // $userVote = Vote::where([
        //     'user_id' => Auth::id(),
        //     'votable_type' => $this->votableType,
        //     'votable_id' => $this->votableId,
        // ])->first();
        //
        // $this->userRating = $userVote ? $userVote->rating : 0;

        // Mock data for demo
        $this->userRating = 0;
    }

    public function vote($rating)
    {
        if (! Auth::check()) {
            $this->dispatch('auth-required', message: 'Необходимо войти в систему для голосования');

            return;
        }

        if (! $this->canVote) {
            $this->dispatch('voting-error', message: 'Вы не можете голосовать за это произведение');

            return;
        }

        if ($rating < 1 || $rating > $this->maxRating) {
            $this->dispatch('voting-error', message: 'Неверная оценка');

            return;
        }

        $this->isVoting = true;

        try {
            $oldRating = $this->userRating;

            // TODO: Save vote to database
            // if ($oldRating > 0) {
            //     // Update existing vote
            //     Vote::where([
            //         'user_id' => Auth::id(),
            //         'votable_type' => $this->votableType,
            //         'votable_id' => $this->votableId,
            //     ])->update(['rating' => $rating]);
            // } else {
            //     // Create new vote
            //     Vote::create([
            //         'user_id' => Auth::id(),
            //         'votable_type' => $this->votableType,
            //         'votable_id' => $this->votableId,
            //         'rating' => $rating,
            //     ]);
            // }

            // Update local state (simulate database changes)
            $this->updateRatingStats($oldRating, $rating);
            $this->userRating = $rating;

            $this->dispatch('vote-cast', [
                'votable_type' => $this->votableType,
                'votable_id' => $this->votableId,
                'rating' => $rating,
                'average_rating' => $this->averageRating,
                'total_votes' => $this->totalVotes,
            ]);

            $this->dispatch('voting-success', message: 'Ваша оценка учтена');

        } catch (\Exception $e) {
            $this->dispatch('voting-error', message: 'Ошибка при сохранении оценки');
        } finally {
            $this->isVoting = false;
        }
    }

    protected function updateRatingStats($oldRating, $newRating)
    {
        if ($oldRating > 0) {
            // Update existing vote
            $totalRatingPoints = $this->averageRating * $this->totalVotes;
            $totalRatingPoints = $totalRatingPoints - $oldRating + $newRating;
            $this->averageRating = $totalRatingPoints / $this->totalVotes;
        } else {
            // New vote
            $totalRatingPoints = $this->averageRating * $this->totalVotes;
            $this->totalVotes++;
            $totalRatingPoints += $newRating;
            $this->averageRating = $totalRatingPoints / $this->totalVotes;
        }

        // Round to 1 decimal place
        $this->averageRating = round($this->averageRating, 1);
    }

    public function removeVote()
    {
        if (! Auth::check() || $this->userRating === 0) {
            return;
        }

        $this->isVoting = true;

        try {
            // TODO: Remove vote from database
            // Vote::where([
            //     'user_id' => Auth::id(),
            //     'votable_type' => $this->votableType,
            //     'votable_id' => $this->votableId,
            // ])->delete();

            // Update local state
            if ($this->totalVotes > 1) {
                $totalRatingPoints = $this->averageRating * $this->totalVotes;
                $totalRatingPoints -= $this->userRating;
                $this->totalVotes--;
                $this->averageRating = round($totalRatingPoints / $this->totalVotes, 1);
            } else {
                $this->averageRating = 0;
                $this->totalVotes = 0;
            }

            $this->userRating = 0;

            $this->dispatch('vote-removed', [
                'votable_type' => $this->votableType,
                'votable_id' => $this->votableId,
                'average_rating' => $this->averageRating,
                'total_votes' => $this->totalVotes,
            ]);

            $this->dispatch('voting-success', message: 'Оценка удалена');

        } catch (\Exception $e) {
            $this->dispatch('voting-error', message: 'Ошибка при удалении оценки');
        } finally {
            $this->isVoting = false;
        }
    }

    public function getStarClass($position)
    {
        $sizeClasses = [
            'sm' => 'w-4 h-4',
            'md' => 'w-5 h-5',
            'lg' => 'w-6 h-6',
        ];

        $size = $sizeClasses[$this->size] ?? $sizeClasses['md'];
        $baseClass = $size.' transition-all duration-200 cursor-pointer';

        if (! $this->canVote) {
            $baseClass .= ' cursor-not-allowed';
        }

        // User's rating stars
        if ($position <= $this->userRating) {
            return $baseClass.' text-manuscript-500 hover:text-manuscript-600';
        }

        // Average rating visualization (for display only)
        if ($this->showAverage && $position <= floor($this->averageRating)) {
            return $baseClass.' text-manuscript-300 dark:text-manuscript-700';
        }

        // Partial star for average rating
        if ($this->showAverage && $position === ceil($this->averageRating) && $this->averageRating % 1 !== 0) {
            return $baseClass.' text-manuscript-300 dark:text-manuscript-700';
        }

        // Empty stars
        if ($this->canVote) {
            return $baseClass.' text-parchment-300 dark:text-ink-600 hover:text-manuscript-400';
        }

        return $baseClass.' text-parchment-300 dark:text-ink-600';
    }

    public function getVotingMessage()
    {
        if (! Auth::check()) {
            return 'Войдите в систему для голосования';
        }

        if (! $this->canVote && $this->authorId === Auth::id()) {
            return 'Нельзя голосовать за собственные работы';
        }

        if (! $this->canVote) {
            return 'Голосование недоступно';
        }

        if ($this->userRating > 0) {
            return 'Ваша оценка: '.$this->userRating.' из '.$this->maxRating;
        }

        return 'Нажмите на звезды для оценки';
    }

    public function render()
    {
        return view('livewire.voting-button');
    }
}
