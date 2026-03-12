<?php
// ============================================================================
// FILE: app/Http/Controllers/InventoryController.php
// INSTRUKSI: TAMBAHKAN method ini di InventoryController (JANGAN hapus yang lain)
// ============================================================================

/**
 * Store new contact (pengirim/penerima/Kebutuhan & Peruntukan)
 * Used by AJAX from kemasan-keluar modal
 */
public function storeContact(Request $request)
{
    try {
        $validated = $request->validate([
            'name' => 'required|string',
            'type' => 'required|in:pengirim,penerima,Kebutuhan & Peruntukan,kebutuhan',
            'category' => 'required|in:masuk,keluar,galon_masuk,galon_keluar',
            'price_type' => 'nullable|string'
        ]);

        $contact = \App\Models\Contact::firstOrCreate($validated);
        return response()->json(['success' => true, 'data' => $contact]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
}

/**
 * Delete contact
 * Used by AJAX from kemasan-keluar modal
 */
public function deleteContact($name, $type, $category)
{
    \App\Models\Contact::where('name', $name)
        ->where('type', $type)
        ->where('category', $category)
        ->delete();
    
    return response()->json(['success' => true]);
}
