<?php
/**
 * App\Controllers\DocumentController
 * Document upload (employee/HR), list, verify (HR).
 */
namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Csrf;
use App\Core\Session;
use App\Models\Document;

class DocumentController extends BaseController
{
    public function index(): void
    {
        $this->requireAuth();
        $role = Session::role();
        $documents = ($role === 'employee')
            ? Document::forUser(Session::userId())
            : Document::all();
        $this->view('hr/documents', compact('documents', 'role'));
    }

    public function upload(): void
    {
        $this->requireAuth();
        Csrf::abortIfInvalid();
        $type = post('type', 'other');
        if (empty($_FILES['file']['size'])) {
            $this->flash('danger', 'Please choose a file to upload.');
            redirect('document');
        }
        try {
            $path = store_upload($_FILES['file'], 'documents', ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx', 'xlsx', 'xls'], 10);
            Document::create(Session::userId(), $type, $path, $_FILES['file']['name']);
            $this->logAction('document_uploaded', $type);
            $this->flash('success', 'Document uploaded.');
        } catch (\RuntimeException $ex) {
            $this->flash('danger', $ex->getMessage());
        }
        redirect('document');
    }

    public function verify(int $id): void
    {
        $this->requireRole(['hr', 'super_admin']);
        Csrf::abortIfInvalid();
        Document::verify($id);
        $this->flash('success', 'Document verified.');
        redirect('document');
    }

    public function delete(int $id): void
    {
        $this->requireAuth();
        Csrf::abortIfInvalid();
        Document::delete($id);
        $this->flash('success', 'Document deleted.');
        redirect('document');
    }

    /** Serve a stored upload for download. */
    public function download(): void
    {
        $this->requireAuth();
        $rel = (string)query('f');
        $rel = ltrim(str_replace(['..', '\\'], ['', '/'], $rel), '/');
        $file = UPLOAD_PATH . '/' . $rel;
        if ($rel === '' || !is_file($file)) {
            http_response_code(404);
            die('File not found.');
        }
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($rel) . '"');
        header('Content-Length: ' . filesize($file));
        readfile($file);
        exit;
    }
}