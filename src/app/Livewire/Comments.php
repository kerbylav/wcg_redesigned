<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

class Comments extends Component
{
    use WithPagination;

    // Props
    public $commentableType;

    public $commentableId;

    public $showTitle = true;

    public $allowGuests = false;

    public $maxDepth = 3;

    public $commentsPerPage = 10;

    // Form data
    #[Validate('required|string|min:3|max:2000')]
    public $newComment = '';

    #[Validate('required|string|min:3|max:2000')]
    public $replyContent = '';

    public $replyingTo = null;

    public $editingComment = null;

    #[Validate('required|string|min:3|max:2000')]
    public $editContent = '';

    // State
    public $comments = [];

    public $totalComments = 0;

    public $sortBy = 'newest'; // newest, oldest, popular

    public $showForm = true;

    public $isLoading = false;

    protected $paginationTheme = 'tailwind';

    public function mount($commentableType, $commentableId, $showTitle = true, $allowGuests = false, $maxDepth = 3)
    {
        $this->commentableType = $commentableType;
        $this->commentableId = $commentableId;
        $this->showTitle = $showTitle;
        $this->allowGuests = $allowGuests;
        $this->maxDepth = $maxDepth;

        $this->loadComments();
    }

    public function loadComments()
    {
        $this->isLoading = true;

        // Mock data - replace with actual database queries
        $this->comments = $this->getMockComments();
        $this->totalComments = count($this->flattenComments($this->comments));

        $this->isLoading = false;
    }

    protected function getMockComments()
    {
        return [
            [
                'id' => 1,
                'user_id' => 1,
                'content' => 'Потрясающее произведение! Особенно понравилась метафора про зимний вечер. Очень атмосферно написано.',
                'author' => [
                    'id' => 1,
                    'name' => 'Анна Литвинова',
                    'avatar' => 'https://images.unsplash.com/photo-1494790108755-2616b612b786?w=40&h=40&fit=crop&crop=face',
                    'verified' => true,
                ],
                'created_at' => '2 часа назад',
                'updated_at' => null,
                'likes_count' => 5,
                'is_liked' => false,
                'can_edit' => false,
                'can_delete' => false,
                'replies' => [
                    [
                        'id' => 2,
                        'user_id' => 2,
                        'parent_id' => 1,
                        'content' => 'Полностью согласен! Автор действительно мастерски создает атмосферу.',
                        'author' => [
                            'id' => 2,
                            'name' => 'Михаил Северов',
                            'avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=40&h=40&fit=crop&crop=face',
                            'verified' => false,
                        ],
                        'created_at' => '1 час назад',
                        'updated_at' => null,
                        'likes_count' => 2,
                        'is_liked' => true,
                        'can_edit' => Auth::check() && Auth::id() === 2,
                        'can_delete' => Auth::check() && Auth::id() === 2,
                        'replies' => [],
                    ],
                ],
            ],
            [
                'id' => 3,
                'user_id' => 3,
                'content' => 'Хороший стиль письма, но, на мой взгляд, концовка могла бы быть более неожиданной. В целом произведение читается легко и с интересом.',
                'author' => [
                    'id' => 3,
                    'name' => 'Елена Морская',
                    'avatar' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=40&h=40&fit=crop&crop=face',
                    'verified' => false,
                ],
                'created_at' => '3 часа назад',
                'updated_at' => null,
                'likes_count' => 1,
                'is_liked' => false,
                'can_edit' => Auth::check() && Auth::id() === 3,
                'can_delete' => Auth::check() && Auth::id() === 3,
                'replies' => [],
            ],
            [
                'id' => 4,
                'user_id' => 4,
                'content' => 'Очень красиво! Напомнило мне детство в деревне у бабушки. Спасибо автору за эти теплые воспоминания.',
                'author' => [
                    'id' => 4,
                    'name' => 'Владимир Романов',
                    'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=40&h=40&fit=crop&crop=face',
                    'verified' => false,
                ],
                'created_at' => '5 часов назад',
                'updated_at' => null,
                'likes_count' => 8,
                'is_liked' => false,
                'can_edit' => Auth::check() && Auth::id() === 4,
                'can_delete' => Auth::check() && Auth::id() === 4,
                'replies' => [],
            ],
        ];
    }

    protected function flattenComments($comments, $depth = 0)
    {
        $flattened = [];
        foreach ($comments as $comment) {
            $flattened[] = $comment;
            if (! empty($comment['replies'])) {
                $flattened = array_merge($flattened, $this->flattenComments($comment['replies'], $depth + 1));
            }
        }

        return $flattened;
    }

    public function addComment()
    {
        if (! Auth::check() && ! $this->allowGuests) {
            $this->dispatch('auth-required', message: 'Необходимо войти в систему для комментирования');

            return;
        }

        $this->validate(['newComment' => 'required|string|min:3|max:2000']);

        try {
            // TODO: Save comment to database
            // $comment = Comment::create([
            //     'commentable_type' => $this->commentableType,
            //     'commentable_id' => $this->commentableId,
            //     'user_id' => Auth::id(),
            //     'content' => $this->newComment,
            //     'parent_id' => null,
            // ]);

            $this->newComment = '';
            $this->loadComments();

            $this->dispatch('comment-added', message: 'Комментарий успешно добавлен');

        } catch (\Exception $e) {
            $this->dispatch('notification', [
                'type' => 'error',
                'message' => 'Ошибка при добавлении комментария',
            ]);
        }
    }

    public function replyTo($commentId)
    {
        if (! Auth::check() && ! $this->allowGuests) {
            $this->dispatch('auth-required', message: 'Необходимо войти в систему для ответа на комментарии');

            return;
        }

        $this->replyingTo = $commentId;
        $this->replyContent = '';
    }

    public function cancelReply()
    {
        $this->replyingTo = null;
        $this->replyContent = '';
    }

    public function submitReply()
    {
        $this->validate(['replyContent' => 'required|string|min:3|max:2000']);

        try {
            // TODO: Save reply to database
            // $reply = Comment::create([
            //     'commentable_type' => $this->commentableType,
            //     'commentable_id' => $this->commentableId,
            //     'user_id' => Auth::id(),
            //     'content' => $this->replyContent,
            //     'parent_id' => $this->replyingTo,
            // ]);

            $this->replyingTo = null;
            $this->replyContent = '';
            $this->loadComments();

            $this->dispatch('reply-added', message: 'Ответ успешно добавлен');

        } catch (\Exception $e) {
            $this->dispatch('notification', [
                'type' => 'error',
                'message' => 'Ошибка при добавлении ответа',
            ]);
        }
    }

    public function editComment($commentId)
    {
        $comment = $this->findCommentById($commentId);
        if ($comment && $comment['can_edit']) {
            $this->editingComment = $commentId;
            $this->editContent = $comment['content'];
        }
    }

    public function cancelEdit()
    {
        $this->editingComment = null;
        $this->editContent = '';
    }

    public function saveEdit()
    {
        $this->validate(['editContent' => 'required|string|min:3|max:2000']);

        try {
            // TODO: Update comment in database
            // $comment = Comment::find($this->editingComment);
            // $comment->update(['content' => $this->editContent]);

            $this->editingComment = null;
            $this->editContent = '';
            $this->loadComments();

            $this->dispatch('comment-updated', message: 'Комментарий обновлен');

        } catch (\Exception $e) {
            $this->dispatch('notification', [
                'type' => 'error',
                'message' => 'Ошибка при обновлении комментария',
            ]);
        }
    }

    public function deleteComment($commentId)
    {
        $comment = $this->findCommentById($commentId);
        if (! $comment || ! $comment['can_delete']) {
            return;
        }

        try {
            // TODO: Delete comment from database
            // Comment::find($commentId)->delete();

            $this->loadComments();
            $this->dispatch('comment-deleted', message: 'Комментарий удален');

        } catch (\Exception $e) {
            $this->dispatch('notification', [
                'type' => 'error',
                'message' => 'Ошибка при удалении комментария',
            ]);
        }
    }

    public function toggleCommentLike($commentId)
    {
        if (! Auth::check()) {
            $this->dispatch('auth-required', message: 'Необходимо войти в систему для оценки комментариев');

            return;
        }

        try {
            // TODO: Toggle like in database
            $this->loadComments();

        } catch (\Exception $e) {
            $this->dispatch('notification', [
                'type' => 'error',
                'message' => 'Ошибка при оценке комментария',
            ]);
        }
    }

    public function reportComment($commentId)
    {
        if (! Auth::check()) {
            $this->dispatch('auth-required', message: 'Необходимо войти в систему для жалоб');

            return;
        }

        // TODO: Implement reporting functionality
        $this->dispatch('comment-reported', message: 'Жалоба отправлена модераторам');
    }

    protected function findCommentById($id, $comments = null)
    {
        $comments = $comments ?: $this->comments;

        foreach ($comments as $comment) {
            if ($comment['id'] == $id) {
                return $comment;
            }
            if (! empty($comment['replies'])) {
                $found = $this->findCommentById($id, $comment['replies']);
                if ($found) {
                    return $found;
                }
            }
        }

        return null;
    }

    public function updatedSortBy()
    {
        $this->loadComments();
    }

    public function render()
    {
        return view('livewire.comments', [
            'comments' => $this->comments,
            'totalComments' => $this->totalComments,
            'isLoading' => $this->isLoading,
        ]);
    }
}
