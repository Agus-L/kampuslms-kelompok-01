<x-layout :title="'Daftar Penugasan — ' . $course->name">
    <div class="page-container">
        {{-- Breadcrumb --}}
        <nav class="breadcrumb">
            @if(auth()->user()->role === 'dosen')
                <a href="{{ route('dosen.courses.index') }}" class="breadcrumb-link">Mata Kuliah</a>
                <span class="breadcrumb-separator">›</span>
                <a href="{{ route('dosen.courses.show', $course) }}" class="breadcrumb-link">{{ $course->name }}</a>
            @else
                <a href="{{ route('mahasiswa.courses.index') }}" class="breadcrumb-link">Mata Kuliah</a>
                <span class="breadcrumb-separator">›</span>
                <a href="{{ route('mahasiswa.courses.show', $course) }}" class="breadcrumb-link">{{ $course->name }}</a>
            @endif
            <span class="breadcrumb-separator">›</span>
            <span class="breadcrumb-current">Tugas</span>
        </nav>

        {{-- Header --}}
        <div class="page-header">
            <div class="page-header-top">
                <div>
                    <h1 class="page-title">📝 Daftar Penugasan: {{ $course->name }}</h1>
                    <p class="page-subtitle">{{ $course->code }} • {{ $course->sks }} SKS • Dosen: {{ $course->lecturer->name ?? '-' }}</p>
                </div>
                @can('create', [\App\Models\Assignment::class, $course])
                <div>
                    <a href="{{ route('dosen.courses.assignments.create', $course) }}" class="btn btn-create">
                        + Buat Tugas Baru
                    </a>
                </div>
                @endcan
            </div>
        </div>

        {{-- Navigasi Tab Kursus (Materi & Tugas) --}}
        @php
            $rolePrefix = auth()->user()->role === 'dosen' ? 'dosen' : 'mahasiswa';
        @endphp
        <div style="display: flex; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 1.5rem; border-bottom: 1px solid var(--card-border, #334155); padding-bottom: 0.75rem;">
            <a href="{{ route($rolePrefix . '.courses.materials.index', $course) }}"
               style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.5rem 1.1rem; border-radius: 0.5rem; font-weight: 600; font-size: 0.9rem; text-decoration: none; background: var(--card-bg, #1e293b); color: var(--text-muted, #94a3b8); border: 1px solid var(--card-border, #334155);">
                📑 Materi Kuliah
            </a>
            <a href="{{ route($rolePrefix . '.courses.assignments.index', $course) }}"
               style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.5rem 1.1rem; border-radius: 0.5rem; font-weight: 600; font-size: 0.9rem; text-decoration: none; background: var(--primary, #6366f1); color: #ffffff;">
                📝 Penugasan
            </a>
        </div>

        {{-- List Tugas --}}
        @if ($assignments->isEmpty())
            @can('create', [\App\Models\Assignment::class, $course])
                <x-empty-state
                    icon="📋"
                    title="Belum Ada Tugas"
                    message="Belum ada penugasan yang dibuat untuk mata kuliah ini. Buat tugas pertama untuk dibagikan ke mahasiswa."
                    :actionUrl="route('dosen.courses.assignments.create', $course)"
                    actionLabel="+ Buat Tugas Baru"
                    :secondaryUrl="route('dosen.courses.show', $course)"
                    secondaryLabel="← Detail MK"
                />
            @else
                <x-empty-state
                    icon="📋"
                    title="Belum Ada Tugas"
                    message="Belum ada tugas yang diterbitkan untuk mata kuliah ini. Dosen akan menambahkannya nanti."
                    :actionUrl="route('mahasiswa.courses.show', $course)"
                    actionLabel="← Kembali ke Detail MK"
                />
            @endcan
        @else
            <div style="display: grid; gap: 1rem;">
                @foreach ($assignments as $assignment)
                    <div style="background: var(--card-bg, #1e293b); border: 1px solid var(--card-border, #334155); border-radius: 0.75rem; padding: 1.25rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                        <div>
                            <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 0.35rem;">
                                <span style="font-size: 1.2rem;">📝</span>
                                <h3 style="font-size: 1.1rem; font-weight: 700; color: var(--text-main, #f8fafc); margin: 0;">
                                    {{ $assignment->title }}
                                </h3>
                                <span style="font-size: 0.75rem; padding: 0.15rem 0.5rem; border-radius: 9999px; background: rgba(59, 130, 246, 0.15); color: #60a5fa; font-weight: 600;">
                                    Maks Nilai: {{ $assignment->max_score }}
                                </span>
                            </div>
                            <p style="color: var(--text-muted, #94a3b8); font-size: 0.85rem; margin: 0 0 0.5rem 0;">
                                {{ Str::limit($assignment->instructions, 120) }}
                            </p>
                            <div style="display: flex; gap: 1rem; flex-wrap: wrap; font-size: 0.78rem; color: var(--text-muted, #94a3b8);">
                                <span>⏰ Tenggat Waktu: <strong style="color: #f87171;">{{ $assignment->due_at ? $assignment->due_at->format('d M Y, H:i') . ' WITA' : 'Tanpa batas waktu' }}</strong></span>
                                @php
                                    $statusLabels = [
                                        'published' => 'Dipublikasikan',
                                        'draft' => 'Draft',
                                        'closed' => 'Ditutup',
                                    ];
                                @endphp
                                <span>Status: <strong style="color: var(--text-main, #f8fafc);">{{ $statusLabels[$assignment->status] ?? ucfirst($assignment->status) }}</strong></span>
                            </div>
                        </div>

                        <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; align-items: center;">
                            @if(auth()->user()->role === 'dosen')
                                <a href="{{ route('dosen.assignments.show', $assignment) }}" class="btn btn-secondary" style="font-size: 0.82rem; padding: 0.4rem 0.8rem;">
                                    Detail & Pengumpulan
                                </a>
                                @can('update', $assignment)
                                <a href="{{ route('dosen.assignments.edit', $assignment) }}" class="btn btn-edit" style="font-size: 0.82rem; padding: 0.4rem 0.8rem;">
                                    ✏️ Edit
                                </a>
                                @endcan
                                @can('delete', $assignment)
                                <form action="{{ route('dosen.assignments.destroy', $assignment) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tugas ini?');" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-delete" style="font-size: 0.82rem; padding: 0.4rem 0.8rem;">
                                        🗑️ Hapus
                                    </button>
                                </form>
                                @endcan
                            @else
                                <a href="{{ route('mahasiswa.assignments.show', $assignment) }}" class="btn btn-secondary" style="font-size: 0.82rem; padding: 0.4rem 0.8rem;">
                                    Lihat Instruksi & Kumpul
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div style="margin-top: 1.5rem;">
                {{ $assignments->links() }}
            </div>
        @endif
    </div>
</x-layout>
