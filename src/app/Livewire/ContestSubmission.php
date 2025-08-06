<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class ContestSubmission extends Component
{
    use WithFileUploads;

    #[Validate('required|string|max:200')]
    public $title = '';

    #[Validate('required|string|min:50|max:50000')]
    public $content = '';

    #[Validate('nullable|string|max:500')]
    public $authorNotes = '';

    #[Validate('nullable|file|mimes:pdf,doc,docx,txt|max:10240')]
    public $file = null;

    public $submissionType = 'text'; // 'text' or 'file'

    public $wordCount = 0;

    public $characterCount = 0;

    public $maxWords = 1000;

    public $maxCharacters = 50000;

    public $isSubmitted = false;

    public $contestId;

    public $contestTitle;

    public $submissionSuccess = false;

    public $agreesToTerms = false;

    public function mount($contestId = null, $contestTitle = 'Конкурс')
    {
        $this->contestId = $contestId;
        $this->contestTitle = $contestTitle;
    }

    public function updatedContent()
    {
        $this->countWords();
    }

    public function updatedSubmissionType()
    {
        // Reset form when switching between text/file submission
        if ($this->submissionType === 'file') {
            $this->content = '';
            $this->wordCount = 0;
            $this->characterCount = 0;
        } else {
            $this->file = null;
        }
    }

    public function countWords()
    {
        $text = trim($this->content);
        $this->characterCount = mb_strlen($text);

        if (empty($text)) {
            $this->wordCount = 0;

            return;
        }

        // Count words (handles Russian text properly)
        $words = preg_split('/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
        $this->wordCount = count($words);
    }

    public function getWordCountColor()
    {
        $percentage = ($this->wordCount / $this->maxWords) * 100;

        if ($percentage < 50) {
            return 'text-success-600 dark:text-success-400';
        }
        if ($percentage < 80) {
            return 'text-warning-600 dark:text-warning-400';
        }
        if ($percentage <= 100) {
            return 'text-error-600 dark:text-error-400';
        }

        return 'text-error-700 dark:text-error-300 font-bold';
    }

    public function getProgressBarColor()
    {
        $percentage = ($this->wordCount / $this->maxWords) * 100;

        if ($percentage < 50) {
            return 'bg-success-500';
        }
        if ($percentage < 80) {
            return 'bg-warning-500';
        }

        return 'bg-error-500';
    }

    public function getProgressPercentage()
    {
        return min(($this->wordCount / $this->maxWords) * 100, 100);
    }

    public function submit()
    {
        // Check if user is authenticated
        if (! Auth::check()) {
            $this->addError('auth', 'Необходимо войти в систему для подачи заявки.');

            return;
        }

        // Check terms agreement
        if (! $this->agreesToTerms) {
            $this->addError('terms', 'Необходимо согласиться с правилами конкурса.');

            return;
        }

        // Validate the form
        $this->validate();

        // Additional validation for text submissions
        if ($this->submissionType === 'text') {
            if ($this->wordCount > $this->maxWords) {
                $this->addError('content', "Превышен лимит слов. Максимум: {$this->maxWords} слов.");

                return;
            }

            if ($this->wordCount < 10) {
                $this->addError('content', 'Слишком короткое произведение. Минимум: 10 слов.');

                return;
            }
        }

        try {
            // Here would be the logic to save the submission to database
            // For demo purposes, we'll just simulate success

            // Simulate processing time
            sleep(1);

            // TODO: Implement actual database saving logic
            // $submission = ContestSubmission::create([
            //     'contest_id' => $this->contestId,
            //     'user_id' => Auth::id(),
            //     'title' => $this->title,
            //     'content' => $this->submissionType === 'text' ? $this->content : null,
            //     'file_path' => $this->submissionType === 'file' && $this->file ? $this->file->store('contest-submissions') : null,
            //     'author_notes' => $this->authorNotes,
            //     'word_count' => $this->wordCount,
            //     'submission_type' => $this->submissionType,
            //     'status' => 'submitted',
            //     'submitted_at' => now(),
            // ]);

            $this->submissionSuccess = true;
            $this->isSubmitted = true;

            // Reset form
            $this->reset(['title', 'content', 'authorNotes', 'file', 'wordCount', 'characterCount', 'agreesToTerms']);

            // Dispatch success event
            $this->dispatch('submission-success', message: 'Ваша заявка успешно отправлена!');

        } catch (\Exception $e) {
            $this->addError('general', 'Произошла ошибка при отправке заявки. Попробуйте еще раз.');

            // Log the error for debugging
            \Log::error('Contest submission error: '.$e->getMessage());
        }
    }

    public function resetForm()
    {
        $this->reset();
        $this->submissionSuccess = false;
        $this->isSubmitted = false;
    }

    public function render()
    {
        return view('livewire.contest-submission');
    }
}
