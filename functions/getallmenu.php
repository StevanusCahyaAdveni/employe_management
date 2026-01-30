<?php

/**
 * Fungsi untuk mengambil semua menu dari sidebar secara dinamis
 * 
 * @return array Array menu dengan format [
 *     ['page' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'bi-file-earmark-medical-fill'],
 *     ['page' => 'users_user-management', 'label' => 'User Management', 'icon' => 'bi-people-fill'],
 *     ...
 * ]
 */
function getAllMenu()
{
    $sidebarPath = __DIR__ . '/../sidebar.php';

    if (!file_exists($sidebarPath)) {
        return [];
    }

    $sidebarContent = file_get_contents($sidebarPath);
    $menus = [];

    // Pattern lebih sederhana: ambil semua $sidebarPage dan <span> setelahnya
    preg_match_all(
        '/\$sidebarPage\s*=\s*["\']([^"\']+)["\'];.*?<span>([^<]+)<\/span>/s',
        $sidebarContent,
        $matches,
        PREG_SET_ORDER
    );

    foreach ($matches as $match) {
        $page = trim($match[1]);
        $label = trim($match[2]);

        // Extract icon jika ada
        $icon = 'bi-circle';
        if (preg_match('/<i[^>]+class=["\']([^"\']*bi-[^"\']*)["\']/', $match[0], $iconMatch)) {
            $icon = trim($iconMatch[1]);
        }

        $menus[] = [
            'page' => $page,
            'label' => $label,
            'icon' => $icon
        ];
    }

    return $menus;
}

/**
 * Fungsi untuk mendapatkan menu dalam format untuk Select2
 * 
 * @return array Array untuk Select2 dengan format [
 *     ['id' => 'page_name', 'text' => 'Menu Label'],
 *     ...
 * ]
 */
function getAllMenuForSelect2()
{
    $menus = getAllMenu();
    $result = [];

    foreach ($menus as $menu) {
        $result[] = [
            'id' => $menu['page'],
            'text' => $menu['label']
        ];
    }

    return $result;
}

/**
 * Cek apakah user memiliki akses ke menu tertentu
 * 
 * @param string $page Page yang ingin diakses (contoh: 'users_user-management')
 * @param string|array $userAccess Akses user (JSON string atau array)
 * @return bool True jika punya akses, false jika tidak
 */
function hasMenuAccess($page, $userAccess)
{
    // Jika userAccess adalah JSON string, decode dulu
    if (is_string($userAccess)) {
        $accessArray = json_decode($userAccess, true);
        if (!is_array($accessArray)) {
            // Jika bukan JSON valid, coba split by comma (backward compatibility)
            $accessArray = array_map('trim', explode(',', $userAccess));
        }
    } else {
        $accessArray = (array) $userAccess;
    }

    // Dashboard selalu bisa diakses
    if ($page === 'dashboard') {
        return true;
    }

    // Cek apakah page ada dalam akses user
    return in_array($page, $accessArray);
}

/**
 * Filter menu berdasarkan akses user
 * 
 * @param string|array $userAccess Akses user (JSON string atau array)
 * @return array Array menu yang bisa diakses user
 */
function filterMenuByAccess($userAccess)
{
    $allMenus = getAllMenu();
    $filteredMenus = [];

    foreach ($allMenus as $menu) {
        if (hasMenuAccess($menu['page'], $userAccess)) {
            $filteredMenus[] = $menu;
        }
    }

    return $filteredMenus;
}
