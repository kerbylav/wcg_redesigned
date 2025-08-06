<?php

namespace App\Livewire;

use Livewire\Attributes\Validate;
use Livewire\Component;

class LiveSearch extends Component
{
    #[Validate('string|min:2|max:100')]
    public $query = '';

    public $results = [];

    public $isOpen = false;

    public $selectedIndex = -1;

    public $totalResults = 0;

    public $loading = false;

    public $recentSearches = [];

    // Search categories
    public $showContests = true;

    public $showPosts = true;

    public $showUsers = true;

    protected $queryString = [
        'query' => ['except' => ''],
    ];

    public function mount()
    {
        // Load recent searches from session/cookies
        $this->recentSearches = session('recent_searches', []);
    }

    public function updatedQuery()
    {
        $this->selectedIndex = -1;

        if (strlen(trim($this->query)) < 2) {
            $this->results = [];
            $this->totalResults = 0;
            $this->isOpen = false;

            return;
        }

        $this->loading = true;
        $this->isOpen = true;
        $this->search();
    }

    public function search()
    {
        $query = trim($this->query);

        if (empty($query)) {
            $this->results = [];
            $this->totalResults = 0;
            $this->loading = false;

            return;
        }

        // Simulate database search - replace with actual search logic
        $this->results = $this->performSearch($query);
        $this->totalResults = $this->countResults($this->results);
        $this->loading = false;
    }

    protected function performSearch($query)
    {
        $results = [
            'contests' => [],
            'posts' => [],
            'users' => [],
        ];

        // Mock contest search results
        if ($this->showContests) {
            $contests = [
                [
                    'id' => 'poetry-slam',
                    'title' => 'Поэтический слэм 2025',
                    'type' => 'Поэзия',
                    'status' => 'active',
                    'participants' => 203,
                    'prize' => '100,000₽',
                    'deadline' => '10 февраля 2025',
                ],
                [
                    'id' => 'winter-tale',
                    'title' => 'Зимняя сказка',
                    'type' => 'Проза',
                    'status' => 'active',
                    'participants' => 142,
                    'prize' => '50,000₽',
                    'deadline' => '15 января 2025',
                ],
                [
                    'id' => 'microprose',
                    'title' => 'Микропроза',
                    'type' => 'Проза',
                    'status' => 'new',
                    'participants' => 89,
                    'prize' => '30,000₽',
                    'deadline' => '28 января 2025',
                ],
            ];

            $results['contests'] = array_filter($contests, function ($contest) use ($query) {
                return stripos($contest['title'], $query) !== false ||
                       stripos($contest['type'], $query) !== false;
            });

            $results['contests'] = array_slice($results['contests'], 0, 5);
        }

        // Mock post search results
        if ($this->showPosts) {
            $posts = [
                [
                    'id' => 'last-snow',
                    'title' => 'Последний снег',
                    'excerpt' => 'Городские улицы покрылись тонким слоем первого снега...',
                    'author' => 'Анна Литвинова',
                    'author_avatar' => 'https://images.unsplash.com/photo-1494790108755-2616b612b786?w=32&h=32&fit=crop&crop=face',
                    'category' => 'Рассказ',
                    'likes' => 24,
                    'reading_time' => 4,
                    'published_at' => '2 часа назад',
                ],
                [
                    'id' => 'city-rhythms',
                    'title' => 'Ритмы города',
                    'excerpt' => 'Пульс улиц в сердце бьется, неоновый свет струится...',
                    'author' => 'Михаил Северов',
                    'author_avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=32&h=32&fit=crop&crop=face',
                    'category' => 'Стихи',
                    'likes' => 18,
                    'reading_time' => 2,
                    'published_at' => '5 часов назад',
                ],
            ];

            $results['posts'] = array_filter($posts, function ($post) use ($query) {
                return stripos($post['title'], $query) !== false ||
                       stripos($post['excerpt'], $query) !== false ||
                       stripos($post['author'], $query) !== false ||
                       stripos($post['category'], $query) !== false;
            });

            $results['posts'] = array_slice($results['posts'], 0, 5);
        }

        // Mock user search results
        if ($this->showUsers) {
            $users = [
                [
                    'id' => 'anna-litvinova',
                    'name' => 'Анна Литвинова',
                    'avatar' => 'https://images.unsplash.com/photo-1494790108755-2616b612b786?w=32&h=32&fit=crop&crop=face',
                    'bio' => 'Писатель, автор рассказов и новелл',
                    'posts_count' => 47,
                    'followers' => 1205,
                    'verified' => true,
                ],
                [
                    'id' => 'mikhail-severov',
                    'name' => 'Михаил Северов',
                    'avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=32&h=32&fit=crop&crop=face',
                    'bio' => 'Поэт, участник литературных слэмов',
                    'posts_count' => 23,
                    'followers' => 867,
                    'verified' => false,
                ],
            ];

            $results['users'] = array_filter($users, function ($user) use ($query) {
                return stripos($user['name'], $query) !== false ||
                       stripos($user['bio'], $query) !== false;
            });

            $results['users'] = array_slice($results['users'], 0, 5);
        }

        return $results;
    }

    protected function countResults($results)
    {
        return count($results['contests']) + count($results['posts']) + count($results['users']);
    }

    public function selectResult($type, $id)
    {
        // Save to recent searches
        $this->saveRecentSearch($this->query);

        // Navigate to result
        switch ($type) {
            case 'contest':
                return redirect()->route('contests.show', $id);
            case 'post':
                return redirect()->route('posts.show', $id);
            case 'user':
                return redirect()->route('profile.show', $id);
        }
    }

    public function viewAllResults()
    {
        $this->saveRecentSearch($this->query);

        return redirect()->route('search', ['q' => $this->query]);
    }

    public function selectNext()
    {
        $maxIndex = $this->totalResults - 1;
        $this->selectedIndex = min($this->selectedIndex + 1, $maxIndex);
    }

    public function selectPrevious()
    {
        $this->selectedIndex = max($this->selectedIndex - 1, -1);
    }

    public function selectCurrent()
    {
        // Handle selecting currently highlighted result
        // Implementation would depend on how results are indexed
    }

    public function clearSearch()
    {
        $this->query = '';
        $this->results = [];
        $this->totalResults = 0;
        $this->isOpen = false;
        $this->selectedIndex = -1;
    }

    public function closeSearch()
    {
        $this->isOpen = false;
        $this->selectedIndex = -1;
    }

    protected function saveRecentSearch($query)
    {
        $recentSearches = session('recent_searches', []);

        // Remove if already exists to move to top
        $recentSearches = array_filter($recentSearches, fn ($search) => $search !== $query);

        // Add to beginning
        array_unshift($recentSearches, $query);

        // Keep only last 10 searches
        $recentSearches = array_slice($recentSearches, 0, 10);

        session(['recent_searches' => $recentSearches]);
        $this->recentSearches = $recentSearches;
    }

    public function useRecentSearch($query)
    {
        $this->query = $query;
        $this->search();
    }

    public function clearRecentSearches()
    {
        session()->forget('recent_searches');
        $this->recentSearches = [];
    }

    public function render()
    {
        return view('livewire.live-search');
    }
}
