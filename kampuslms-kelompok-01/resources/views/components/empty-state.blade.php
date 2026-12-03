@props([
    'icon' => '📭',
    'title' => 'Belum Ada Data',
    'message' => 'Data masih kosong saat ini.',
    'actionUrl' => null,
    'actionLabel' => null,
    'secondaryUrl' => null,
    'secondaryLabel' => null,
    'compact' => false,
    'dashed' => false,
])

<div {{ $attributes->merge([
    'style' => sprintf(
        'grid-column: 1 / -1; text-align: center; padding: %s; background: %s; border: 1px %s var(--card-border, #334155); border-radius: %s; color: var(--text-muted, #94a3b8);',
        $compact ? '2rem 1rem' : '3rem 1.25rem',
        $compact ? 'var(--bg, rgba(15, 23, 42, 0.4))' : 'var(--card-bg, #1e293b)',
        $dashed ? 'dashed' : 'solid',
        $compact ? '0.75rem' : '1rem'
    ),
]) }}>
    <div style="font-size: {{ $compact ? '2rem' : '2.75rem' }}; margin-bottom: 0.5rem; line-height: 1.1;">
        {{ $icon }}
    </div>

    @if ($title)
        <h3 style="color: var(--text-main, #f8fafc); font-weight: 700; font-size: {{ $compact ? '1rem' : '1.15rem' }}; margin: 0 0 0.35rem 0;">
            {{ $title }}
        </h3>
    @endif

    <p style="margin: 0 auto {{ ($actionUrl || $secondaryUrl || $slot->isNotEmpty()) ? '1.15rem' : '0' }} auto; font-size: 0.9rem; line-height: 1.5; max-width: 460px; color: var(--text-muted, #94a3b8);">
        {{ $message }}
    </p>

    @if ($actionUrl && $actionLabel)
        <div style="display: flex; justify-content: center; gap: 0.75rem; flex-wrap: wrap;">
            <a href="{{ $actionUrl }}"
               class="btn btn-primary"
               style="padding: 0.55rem 1.2rem; font-size: 0.88rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 0.4rem;">
                {{ $actionLabel }}
            </a>

            @if ($secondaryUrl && $secondaryLabel)
                <a href="{{ $secondaryUrl }}"
                   class="btn btn-secondary"
                   style="padding: 0.55rem 1.2rem; font-size: 0.88rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 0.4rem;">
                    {{ $secondaryLabel }}
                </a>
            @endif
        </div>
    @elseif ($secondaryUrl && $secondaryLabel)
        <div style="display: flex; justify-content: center; gap: 0.75rem; flex-wrap: wrap;">
            <a href="{{ $secondaryUrl }}"
               class="btn btn-secondary"
               style="padding: 0.55rem 1.2rem; font-size: 0.88rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 0.4rem;">
                {{ $secondaryLabel }}
            </a>
        </div>
    @endif

    {{ $slot }}
</div>

