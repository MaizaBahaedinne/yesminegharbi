<?php

namespace App\Controllers\Admin;

class Messages extends BaseAdminController
{
    public function index()
    {
        $db = \Config\Database::connect();
        return $this->render('admin/messages', [
            'title'    => 'Messages',
            'messages' => $db->table('contact_messages')->orderBy('created_at', 'DESC')->get()->getResultArray(),
        ]);
    }

    /** Bascule lu / non lu. */
    public function toggleRead(int $id)
    {
        $table   = \Config\Database::connect()->table('contact_messages');
        $message = $table->where('id', $id)->get()->getRowArray();
        if ($message === null) {
            return redirect()->to(base_url('admin/messages'))->with('error', 'Message introuvable.');
        }
        $table->where('id', $id)->update(['is_read' => (int) empty($message['is_read'])]);

        return redirect()->to(base_url('admin/messages'));
    }

    public function delete(int $id)
    {
        \Config\Database::connect()->table('contact_messages')->delete(['id' => $id]);
        return redirect()->to(base_url('admin/messages'))->with('success', 'Message supprimé.');
    }
}
