<?php

namespace App\Livewire\Courses;

use App\Models\Course;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class CourseList extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url]
    public string $status = '';

    public int $perPage = 9;

    public function paginationView(): string
    {
        return 'components.livewire-pagination';
    }

    /**
     * Reset pagination when search query changes.
     */
    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    /**
     * Reset pagination when status filter changes.
     */
    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    /**
     * Clear all active filters.
     */
    public function resetFilters(): void
    {
        $this->reset(['search', 'status']);
        $this->resetPage();
    }

    public function render()
    {
        $user = auth()->user();
        $canSeeAllStatuses = $user && in_array($user->role, ['admin', 'dosen'], true);

        $query = Course::query()
            ->with('lecturer')
            ->withCount([
                'materials',
                'assignments' => function ($q) use ($canSeeAllStatuses) {
                    if (! $canSeeAllStatuses) {
                        $q->where('status', 'published');
                    }
                },
            ])
            ->when(! $canSeeAllStatuses, function ($q) {
                $q->where('status', 'active');
            })
            ->when($this->search !== '', function ($q) {
                $q->where(function ($sub) {
                    $sub->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('code', 'like', '%'.$this->search.'%')
                        ->orWhereHas('lecturer', function ($lq) {
                            $lq->where('name', 'like', '%'.$this->search.'%');
                        });
                });
            })
            ->when($canSeeAllStatuses && $this->status !== '', function ($q) {
                $q->where('status', $this->status);
            })
            ->latest();

        $courses = $query->paginate($this->perPage);

        $activeCount = Course::where('status', 'active')->count();
        $stats = [
            'total' => $canSeeAllStatuses ? Course::count() : $activeCount,
            'active' => $activeCount,
            'draft' => $canSeeAllStatuses ? Course::where('status', 'draft')->count() : 0,
            'archived' => $canSeeAllStatuses ? Course::where('status', 'archived')->count() : 0,
        ];

        return view('livewire.courses.course-list', [
            'courses' => $courses,
            'stats' => $stats,
        ]);
    }
}
