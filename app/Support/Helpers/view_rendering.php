<?php

function append_body_classes(array &$bodyClasses, string $classes): void
{
    if ($classes === '') {
        return;
    }
    $extraClasses = preg_split('/\s+/', trim($classes));
    if (! is_array($extraClasses)) {
        return;
    }
    foreach ($extraClasses as $extraClass) {
        $extraClass = trim((string) $extraClass);
        if ($extraClass === '') {
            continue;
        }
        $bodyClasses[] = $extraClass;
    }
}

function body_class_attr(array $bodyClasses): string
{
    return ' class="'.h(implode(' ', array_values(array_unique($bodyClasses)))).'"';
}

function icon_svg(string $name): string
{
    if ($name === 'menu') {
        return '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 7h16M4 12h16M4 17h16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>';
    }
    if ($name === 'print') {
        return '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 9V4h12v5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><rect x="4" y="9" width="16" height="8" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M7 17h10v3H7z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="17" cy="12.5" r="0.8" fill="currentColor"/></svg>';
    }
    if ($name === 'eye') {
        return '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M1.5 12s3.8-6 10.5-6 10.5 6 10.5 6-3.8 6-10.5 6S1.5 12 1.5 12z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>';
    }
    if ($name === 'trash') {
        return '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3 6h18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M8 6V4h8v2" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M6 6l1.2 13a2 2 0 0 0 2 1.8h5.6a2 2 0 0 0 2-1.8L18 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M10 11v6M14 11v6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>';
    }

    return '';
}

function page_header_active_group(string $currentPage): string
{
    if ($currentPage === 'worship_penatalayan') {
        return 'worship';
    }
    if ($currentPage === 'settings') {
        return 'settings';
    }

    return '';
}

function frontend_asset_domain(string $currentPage = '', string $bodyClass = ''): string
{
    $context = strtolower(trim($currentPage.' '.$bodyClass));
    if (str_contains($context, 'worship') || str_contains($context, 'penatalayan')) {
        return 'worship';
    }
    if (str_contains($context, 'page-login')) {
        return 'public';
    }

    return 'core';
}

function render_app_document_head(string $app, string $currentPage = '', string $bodyClass = ''): void
{
    echo "<!doctype html>\n";
    echo "<html lang=\"id\">\n";
    echo "<head>\n";
    echo "  <meta charset=\"utf-8\">\n";
    echo "  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">\n";
    echo '  <title>'.$app."</title>\n";
    $logoVersion = asset_version('assets/logo.png');
    echo '  <link rel="icon" type="image/png" href="/assets/logo.png'.$logoVersion."\">\n";
    echo '  <link rel="shortcut icon" type="image/png" href="/assets/logo.png'.$logoVersion."\">\n";
    $cssVersion = asset_version('assets/style.css');
    echo '  <link rel="stylesheet" href="/assets/style.css'.$cssVersion."\">\n";
    echo "</head>\n";
}

function render_alert(string $tone, string $message): void
{
    echo '<div class="alert '.h($tone).'">'.h($message)."</div>\n";
}

function render_condition_alerts(array $alerts): void
{
    foreach ($alerts as $alert) {
        if (empty($alert['when'])) {
            continue;
        }
        $message = trim((string) ($alert['message'] ?? ''));
        if ($message === '') {
            continue;
        }
        $tone = trim((string) ($alert['tone'] ?? 'success'));
        render_alert($tone !== '' ? $tone : 'success', $message);
    }
}

function render_mapped_error_alert(string $errorCode, array $errorMessages, string $tone = 'danger'): bool
{
    if ($errorCode === '' || ! isset($errorMessages[$errorCode])) {
        return false;
    }
    render_alert($tone, (string) $errorMessages[$errorCode]);

    return true;
}

function render_app_script_tag(): void
{
    $jsVersion = asset_version('assets/app.js');
    echo '<script src="/assets/app.js'.$jsVersion."\"></script>\n";
}

function render_sidebar_nav_link(string $label, string $href, bool $active, string $indent = '        '): void
{
    $class = $active ? 'nav-item active' : 'nav-item';
    echo $indent.'<a class="'.h($class).'" href="'.h($href).'">'.h($label)."</a>\n";
}

function render_sidebar_nav_group(string $label, string $groupKey, array $items, string $currentPage, string $activeGroup): void
{
    $isOpen = $activeGroup === $groupKey;
    $summaryClass = $isOpen ? 'nav-item active has-sub' : 'nav-item has-sub';
    echo '        <details class="nav-group"'.($isOpen ? ' open' : '').">\n";
    echo '          <summary class="'.h($summaryClass).'">'.h($label)."<span class=\"chevron\">&#9662;</span></summary>\n";
    echo "          <div class=\"nav-sub\">\n";
    foreach ($items as $item) {
        $page = trim((string) ($item['page'] ?? ''));
        $href = trim((string) ($item['href'] ?? ''));
        $isActive = $page !== '' && $page === $currentPage;
        render_sidebar_nav_link((string) ($item['label'] ?? ''), $href, $isActive, '            ');
    }
    echo "          </div>\n";
    echo "        </details>\n";
}

function render_worship_penatalayan_schedule_png(array $schedule): ?string
{
    if (! function_exists('imagecreatetruecolor')) {
        return null;
    }

    $weekDates = is_array($schedule['week_dates'] ?? null) ? $schedule['week_dates'] : [];
    $rows = is_array($schedule['rows'] ?? null) ? $schedule['rows'] : [];
    $weekCount = max(1, count($weekDates));
    $margin = 24;
    $roleColumnWidth = 180;
    $weekColumnWidth = $weekCount >= 5 ? 132 : 148;
    $tableWidth = $roleColumnWidth + ($weekCount * $weekColumnWidth);

    $titleText = default_worship_penatalayan_title((string) ($schedule['month'] ?? date('Y-m')));
    $updateText = trim((string) ($schedule['update_note'] ?? ''));
    $titleLines = worship_penatalayan_svg_wrap_lines($titleText, 54);
    $updateLines = $updateText !== '' ? worship_penatalayan_svg_wrap_lines($updateText, 48) : [];
    $titleBlockHeight = 26 + (count($titleLines) * 28) + (count($updateLines) > 0 ? 12 + (count($updateLines) * 18) : 0);

    $fontRegular = worship_penatalayan_font_path(false);
    $fontBold = worship_penatalayan_font_path(true);
    if ($fontBold === '') {
        $fontBold = $fontRegular;
    }

    $headerHeight = 50;
    $rowLayouts = [];
    foreach ($rows as $row) {
        if (! is_array($row)) {
            continue;
        }
        $roleLabel = trim((string) ($row['role'] ?? '-'));
        if ($roleLabel === '') {
            $roleLabel = '-';
        }
        $roleLayout = worship_penatalayan_png_text_layout($roleLabel, $roleColumnWidth - 18, 13, $fontBold, 16);
        $assignments = is_array($row['assignments'] ?? null) ? $row['assignments'] : [];
        $cellLayoutsByWeek = [];
        $maxBlockHeight = (float) ($roleLayout['height'] ?? 16);
        $isTrainingSchedule = strtolower($roleLabel) === 'jadwal latihan';
        for ($weekIndex = 0; $weekIndex < $weekCount; $weekIndex++) {
            $cellValue = trim((string) ($assignments[$weekIndex] ?? ''));
            if ($isTrainingSchedule) {
                $cellValue = worship_penatalayan_training_label($cellValue, (string) ($schedule['month'] ?? ''));
            }
            $cellLayout = $cellValue !== ''
                ? worship_penatalayan_png_text_layout(
                    $cellValue,
                    $weekColumnWidth - 16,
                    $isTrainingSchedule ? 11 : 13,
                    $fontRegular,
                    $isTrainingSchedule ? 13 : 16,
                    $isTrainingSchedule ? 0 : 4
                )
                : ['lines' => [''], 'extra_gaps' => [], 'height' => 16];
            $cellLayoutsByWeek[] = $cellLayout;
            $maxBlockHeight = max($maxBlockHeight, (float) ($cellLayout['height'] ?? 16));
        }
        $rowHeight = max(34, (int) ceil($maxBlockHeight + 10));
        $rowLayouts[] = [
            'role' => $roleLabel,
            'role_layout' => $roleLayout,
            'cell_layouts' => $cellLayoutsByWeek,
            'height' => $rowHeight,
        ];
    }

    $tableHeight = $headerHeight;
    foreach ($rowLayouts as $layout) {
        $tableHeight += (int) ($layout['height'] ?? 0);
    }
    $imageWidth = ($margin * 2) + $tableWidth;
    $imageHeight = ($margin * 2) + $titleBlockHeight + 18 + $tableHeight;

    $image = imagecreatetruecolor($imageWidth, $imageHeight);
    if ($image === false) {
        return null;
    }
    imageantialias($image, true);
    $white = imagecolorallocate($image, 255, 255, 255);
    $titleBg = imagecolorallocate($image, 229, 231, 235);
    $headerBg = imagecolorallocate($image, 209, 213, 219);
    $roleBg = imagecolorallocate($image, 229, 231, 235);
    $bodyBg = imagecolorallocate($image, 243, 244, 246);
    $trainingBg = imagecolorallocate($image, 254, 243, 199);
    $dark = imagecolorallocate($image, 17, 24, 39);
    $muted = imagecolorallocate($image, 71, 85, 105);
    imagefill($image, 0, 0, $white);

    imagefilledrectangle($image, $margin, $margin, $margin + $tableWidth, $margin + $titleBlockHeight, $titleBg);

    $titleY = $margin + 18;
    worship_penatalayan_png_draw_text($image, $titleLines, $margin + ($tableWidth / 2), $titleY, $dark, [
        'anchor' => 'middle',
        'size' => 24,
        'line_height' => 28,
        'font' => $fontBold,
    ]);
    if (count($updateLines) > 0) {
        $updateY = $titleY + (count($titleLines) * 28) + 8;
        worship_penatalayan_png_draw_text($image, $updateLines, $margin + ($tableWidth / 2), $updateY, $muted, [
            'anchor' => 'middle',
            'size' => 16,
            'line_height' => 18,
            'font' => $fontRegular,
        ]);
    }

    $tableX = $margin;
    $tableY = $margin + $titleBlockHeight + 18;
    imagefilledrectangle($image, $tableX, $tableY, $tableX + $tableWidth, $tableY + $tableHeight, $bodyBg);
    imagefilledrectangle($image, $tableX, $tableY, $tableX + $tableWidth, $tableY + $headerHeight, $headerBg);

    $rowY = $tableY + $headerHeight;
    foreach ($rowLayouts as $layout) {
        $rowHeight = (int) ($layout['height'] ?? 34);
        $roleLabel = strtolower((string) ($layout['role'] ?? ''));
        imagefilledrectangle($image, $tableX, $rowY, $tableX + $tableWidth, $rowY + $rowHeight, $bodyBg);
        if ($roleLabel === 'jadwal latihan') {
            imagefilledrectangle($image, $tableX, $rowY, $tableX + $tableWidth, $rowY + $rowHeight, $trainingBg);
        } else {
            imagefilledrectangle($image, $tableX, $rowY, $tableX + $roleColumnWidth, $rowY + $rowHeight, $roleBg);
        }
        $rowY += $rowHeight;
    }

    imagesetthickness($image, 1);
    imagerectangle($image, $tableX, $tableY, $tableX + $tableWidth, $tableY + $tableHeight, $dark);
    $roleBoundaryX = $tableX + $roleColumnWidth;
    imageline($image, $roleBoundaryX, $tableY, $roleBoundaryX, $tableY + $tableHeight, $dark);
    for ($weekIndex = 1; $weekIndex < $weekCount; $weekIndex++) {
        $colX = $tableX + $roleColumnWidth + ($weekIndex * $weekColumnWidth);
        imageline($image, $colX, $tableY, $colX, $tableY + $tableHeight, $dark);
    }
    $currentY = $tableY + $headerHeight;
    imageline($image, $tableX, $currentY, $tableX + $tableWidth, $currentY, $dark);
    foreach ($rowLayouts as $layout) {
        $currentY += (int) ($layout['height'] ?? 0);
        imageline($image, $tableX, $currentY, $tableX + $tableWidth, $currentY, $dark);
    }

    $headerRoleLayout = worship_penatalayan_png_text_layout('PELAYAN', $roleColumnWidth - 10, 14, $fontBold, 16);
    worship_penatalayan_png_draw_text($image, $headerRoleLayout['lines'], $tableX + ($roleColumnWidth / 2), $tableY + (($headerHeight - $headerRoleLayout['height']) / 2), $dark, [
        'anchor' => 'middle',
        'size' => 14,
        'line_height' => 16,
        'font' => $fontBold,
        'extra_gaps' => $headerRoleLayout['extra_gaps'],
    ]);
    foreach ($weekDates as $weekIndex => $weekDate) {
        $colX = $tableX + $roleColumnWidth + ($weekIndex * $weekColumnWidth);
        $headerDateLayout = worship_penatalayan_png_text_layout(format_short_indo_weekday_date((string) $weekDate), $weekColumnWidth - 10, 12, $fontBold, 16);
        worship_penatalayan_png_draw_text($image, $headerDateLayout['lines'], $colX + ($weekColumnWidth / 2), $tableY + (($headerHeight - $headerDateLayout['height']) / 2), $dark, [
            'anchor' => 'middle',
            'size' => 12,
            'line_height' => 16,
            'font' => $fontBold,
            'extra_gaps' => $headerDateLayout['extra_gaps'],
        ]);
    }

    $rowTextY = $tableY + $headerHeight;
    foreach ($rowLayouts as $layout) {
        $rowHeight = (int) ($layout['height'] ?? 34);
        $roleLayout = is_array($layout['role_layout'] ?? null) ? $layout['role_layout'] : ['lines' => [''], 'extra_gaps' => [], 'height' => 16];
        worship_penatalayan_png_draw_text($image, $roleLayout['lines'], $tableX + 10, $rowTextY + (($rowHeight - (float) ($roleLayout['height'] ?? 16)) / 2), $dark, [
            'anchor' => 'start',
            'size' => 13,
            'line_height' => 16,
            'font' => $fontBold,
            'extra_gaps' => $roleLayout['extra_gaps'] ?? [],
        ]);
        foreach ($layout['cell_layouts'] ?? [] as $weekIndex => $cellLayout) {
            $colX = $tableX + $roleColumnWidth + ($weekIndex * $weekColumnWidth);
            $cellLayout = is_array($cellLayout) ? $cellLayout : ['lines' => [''], 'extra_gaps' => [], 'height' => 16];
            $isTrainingSchedule = strtolower((string) ($layout['role'] ?? '')) === 'jadwal latihan';
            worship_penatalayan_png_draw_text($image, $cellLayout['lines'], $colX + ($weekColumnWidth / 2), $rowTextY + (($rowHeight - (float) ($cellLayout['height'] ?? 16)) / 2), $dark, [
                'anchor' => 'middle',
                'size' => $isTrainingSchedule ? 11 : 13,
                'line_height' => $isTrainingSchedule ? 13 : 16,
                'font' => $fontRegular,
                'extra_gaps' => $cellLayout['extra_gaps'] ?? [],
            ]);
        }
        $rowTextY += $rowHeight;
    }

    ob_start();
    imagepng($image);
    $pngBinary = ob_get_clean();
    imagedestroy($image);

    return is_string($pngBinary) ? $pngBinary : null;
}

function page_header_plain(string $title, array $settings, string $bodyClass = ''): void
{
    $app = h($settings['church_name'] ?? app_church_name());
    $bodyClasses = ['app-page'];
    append_body_classes($bodyClasses, $bodyClass);
    $classAttr = body_class_attr($bodyClasses);
    render_app_document_head($app, '', $bodyClass);
    echo '<body'.$classAttr.' data-frontend-domain="'.h(frontend_asset_domain('', $bodyClass))."\">\n";
    echo "<main class=\"container\">\n";
}

function page_header(string $title, array $settings, string $currentPage, bool $showTitle = true, string $bodyClass = ''): void
{
    $app = h($settings['church_name'] ?? app_church_name());
    $bodyClasses = ['app-page'];
    $currentPageClass = preg_replace('/[^a-z0-9_-]+/i', '-', strtolower(trim($currentPage)));
    if (is_string($currentPageClass) && $currentPageClass !== '') {
        $bodyClasses[] = 'page-'.$currentPageClass;
    }
    append_body_classes($bodyClasses, $bodyClass);
    $classAttr = body_class_attr($bodyClasses);
    $activeGroup = page_header_active_group($currentPage);
    render_app_document_head($app, $currentPage, $bodyClass);
    echo '<body'.$classAttr.' data-frontend-domain="'.h(frontend_asset_domain($currentPage, $bodyClass))."\">\n";
    echo "<div class=\"app-shell\">\n";
    echo '  <button class="sidebar-toggle" type="button" data-sidebar-toggle aria-controls="app-sidebar" aria-expanded="false" aria-label="Buka menu navigasi" title="Menu">'.icon_svg('menu')."</button>\n";
    echo "  <button class=\"sidebar-backdrop\" type=\"button\" data-sidebar-backdrop aria-label=\"Tutup menu\"></button>\n";
    echo "  <aside class=\"sidebar\" id=\"app-sidebar\">\n";
    echo "    <div class=\"sidebar-brand\">\n";
    echo '      <div class="brand">'.$app."</div>\n";
    echo '      <div class="brand-sub" data-live-jakarta-time>'.h(current_jakarta_time_label())."</div>\n";
    echo "    </div>\n";
    echo "    <div class=\"sidebar-section\">\n";
    echo "      <div class=\"sidebar-label\">Fitur</div>\n";
    echo "      <nav class=\"sidebar-nav\">\n";
    render_sidebar_nav_group('Ibadah Umum', 'worship', [
        ['label' => 'Penatalayan', 'page' => 'worship_penatalayan', 'href' => route('worship.penatalayan')],
    ], $currentPage, $activeGroup);
    render_sidebar_nav_link('Setting', route('settings'), $activeGroup === 'settings');
    echo "      </nav>\n";
    echo "    </div>\n";
    echo '    <form method="post" action="'.h(route('auth.logout'))."\" class=\"sidebar-section\">\n";
    echo '      '.csrf_field()."\n";
    echo "      <input type=\"hidden\" name=\"action\" value=\"logout\">\n";
    echo "      <button class=\"nav-item button\" type=\"submit\">Keluar</button>\n";
    echo "    </form>\n";
    echo "  </aside>\n";
    echo "  <div class=\"app-main\">\n";
    echo "    <main class=\"container\">\n";
    if ($showTitle) {
        echo '  <h1>'.h($title)."</h1>\n";
    }
}

function page_footer_plain(): void
{
    echo "</main>\n";
    render_app_script_tag();
    echo "</body>\n";
    echo "</html>\n";
}

function page_footer(): void
{
    echo "    </main>\n";
    echo "  </div>\n";
    echo "</div>\n";
    render_app_script_tag();
    echo "</body>\n";
    echo "</html>\n";
}
