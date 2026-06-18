<?php

namespace App\Controllers;

use App\Models\Koneksi\NotesModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * RESTful API Controller untuk Notes
 * 
 * Endpoints:
 * GET    /api/notes          - Get all notes
 * GET    /api/notes/{id}      - Get note by ID
 * POST   /api/notes           - Create new note
 * PUT    /api/notes/{id}      - Update note by ID
 * DELETE /api/notes/{id}      - Delete note by ID
 * GET    /api/notes/tingkat/{tingkat}  - Get notes by tingkat
 * GET    /api/notes/kondisi/{kondisi}  - Get notes by kondisi
 * GET    /api/notes/search/{keyword}   - Search notes
 */
class NotesApiController extends BaseController
{
    protected $notesModel;

    public function __construct()
    {
        $this->notesModel = new NotesModel();
    }

    /**
     * Get all notes
     * GET /api/notes
     */
    public function index()
    {
        try {
            $notes = $this->notesModel->findAll();
            
            return $this->respond([
                'status' => 'success',
                'message' => 'Data berhasil diambil',
                'data' => $notes,
                'total' => count($notes)
            ], ResponseInterface::HTTP_OK);
        } catch (\Exception $e) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Gagal mengambil data: ' . $e->getMessage()
            ], ResponseInterface::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Get note by ID
     * GET /api/notes/{id}
     */
    public function show($id = null)
    {
        try {
            if ($id === null) {
                return $this->respond([
                    'status' => 'error',
                    'message' => 'ID tidak boleh kosong'
                ], ResponseInterface::HTTP_BAD_REQUEST);
            }

            $note = $this->notesModel->find($id);
            
            if ($note === null) {
                return $this->respond([
                    'status' => 'error',
                    'message' => 'Data tidak ditemukan'
                ], ResponseInterface::HTTP_NOT_FOUND);
            }

            return $this->respond([
                'status' => 'success',
                'message' => 'Data berhasil diambil',
                'data' => $note
            ], ResponseInterface::HTTP_OK);
        } catch (\Exception $e) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Gagal mengambil data: ' . $e->getMessage()
            ], ResponseInterface::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Create new note
     * POST /api/notes
     */
    public function create()
    {
        try {
            $data = $this->request->getJSON(true);
            
            if (empty($data)) {
                $data = $this->request->getRawInput();
            }
            if (empty($data)) {
                $data = $this->request->getPost();
            }

            // Validasi data
            $validation = \Config\Services::validation();
            $validation->setRules([
                'Title' => 'required|max_length[200]',
                'Kondisi' => 'permit_empty|integer',
                'Tingkat' => 'permit_empty|integer',
                'Details' => 'permit_empty'
            ]);

            if (!$validation->run($data)) {
                return $this->respond([
                    'status' => 'error',
                    'message' => 'Validasi gagal',
                    'errors' => $validation->getErrors()
                ], ResponseInterface::HTTP_BAD_REQUEST);
            }

            // Insert data
            $insertedId = $this->notesModel->insert($data);
            
            if ($insertedId === false) {
                return $this->respond([
                    'status' => 'error',
                    'message' => 'Gagal menyimpan data',
                    'errors' => $this->notesModel->errors()
                ], ResponseInterface::HTTP_BAD_REQUEST);
            }

            // Get inserted data
            $newNote = $this->notesModel->find($insertedId);

            return $this->respond([
                'status' => 'success',
                'message' => 'Data berhasil ditambahkan',
                'data' => $newNote
            ], ResponseInterface::HTTP_CREATED);
        } catch (\Exception $e) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Gagal menyimpan data: ' . $e->getMessage()
            ], ResponseInterface::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Update note by ID
     * PUT /api/notes/{id}
     */
    public function update($id = null)
    {
        try {
            if ($id === null) {
                return $this->respond([
                    'status' => 'error',
                    'message' => 'ID tidak boleh kosong'
                ], ResponseInterface::HTTP_BAD_REQUEST);
            }

            // Check if note exists
            $existingNote = $this->notesModel->find($id);
            if ($existingNote === null) {
                return $this->respond([
                    'status' => 'error',
                    'message' => 'Data tidak ditemukan'
                ], ResponseInterface::HTTP_NOT_FOUND);
            }

            // Get request data
            $data = $this->request->getJSON(true);
            if (empty($data)) {
                $data = $this->request->getRawInput();
            }
            if (empty($data)) {
                $data = $this->request->getPost();
            }

            // Validasi data
            $validation = \Config\Services::validation();
            $validation->setRules([
                'Title' => 'permit_empty|max_length[200]',
                'Kondisi' => 'permit_empty|integer',
                'Tingkat' => 'permit_empty|integer',
                'Details' => 'permit_empty'
            ]);

            if (!$validation->run($data)) {
                return $this->respond([
                    'status' => 'error',
                    'message' => 'Validasi gagal',
                    'errors' => $validation->getErrors()
                ], ResponseInterface::HTTP_BAD_REQUEST);
            }

            // Update data
            $updated = $this->notesModel->update($id, $data);
            
            if ($updated === false) {
                return $this->respond([
                    'status' => 'error',
                    'message' => 'Gagal mengupdate data',
                    'errors' => $this->notesModel->errors()
                ], ResponseInterface::HTTP_BAD_REQUEST);
            }

            // Get updated data
            $updatedNote = $this->notesModel->find($id);

            return $this->respond([
                'status' => 'success',
                'message' => 'Data berhasil diupdate',
                'data' => $updatedNote
            ], ResponseInterface::HTTP_OK);
        } catch (\Exception $e) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Gagal mengupdate data: ' . $e->getMessage()
            ], ResponseInterface::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Delete note by ID
     * DELETE /api/notes/{id}
     */
    public function delete($id = null)
    {
        try {
            if ($id === null) {
                return $this->respond([
                    'status' => 'error',
                    'message' => 'ID tidak boleh kosong'
                ], ResponseInterface::HTTP_BAD_REQUEST);
            }

            // Check if note exists
            $existingNote = $this->notesModel->find($id);
            if ($existingNote === null) {
                return $this->respond([
                    'status' => 'error',
                    'message' => 'Data tidak ditemukan'
                ], ResponseInterface::HTTP_NOT_FOUND);
            }

            // Delete data
            $deleted = $this->notesModel->delete($id);
            
            if ($deleted === false) {
                return $this->respond([
                    'status' => 'error',
                    'message' => 'Gagal menghapus data',
                    'errors' => $this->notesModel->errors()
                ], ResponseInterface::HTTP_BAD_REQUEST);
            }

            return $this->respond([
                'status' => 'success',
                'message' => 'Data berhasil dihapus',
                'data' => ['id' => $id]
            ], ResponseInterface::HTTP_OK);
        } catch (\Exception $e) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Gagal menghapus data: ' . $e->getMessage()
            ], ResponseInterface::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Get notes by tingkat
     * GET /api/notes/tingkat/{tingkat}
     */
    public function getByTingkat($tingkat = null)
    {
        try {
            if ($tingkat === null) {
                return $this->respond([
                    'status' => 'error',
                    'message' => 'Tingkat tidak boleh kosong'
                ], ResponseInterface::HTTP_BAD_REQUEST);
            }

            $notes = $this->notesModel->getByTingkat($tingkat);
            
            return $this->respond([
                'status' => 'success',
                'message' => 'Data berhasil diambil',
                'data' => $notes,
                'total' => count($notes),
                'tingkat' => $tingkat
            ], ResponseInterface::HTTP_OK);
        } catch (\Exception $e) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Gagal mengambil data: ' . $e->getMessage()
            ], ResponseInterface::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Get notes by kondisi
     * GET /api/notes/kondisi/{kondisi}
     */
    public function getByKondisi($kondisi = null)
    {
        try {
            if ($kondisi === null) {
                return $this->respond([
                    'status' => 'error',
                    'message' => 'Kondisi tidak boleh kosong'
                ], ResponseInterface::HTTP_BAD_REQUEST);
            }

            $notes = $this->notesModel->getByKondisi($kondisi);
            
            return $this->respond([
                'status' => 'success',
                'message' => 'Data berhasil diambil',
                'data' => $notes,
                'total' => count($notes),
                'kondisi' => $kondisi
            ], ResponseInterface::HTTP_OK);
        } catch (\Exception $e) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Gagal mengambil data: ' . $e->getMessage()
            ], ResponseInterface::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Search notes
     * GET /api/notes/search/{keyword}
     */
    public function search($keyword = null)
    {
        try {
            // Get keyword from URL or query parameter
            if ($keyword === null) {
                $keyword = $this->request->getGet('keyword');
            }

            if (empty($keyword)) {
                return $this->respond([
                    'status' => 'error',
                    'message' => 'Keyword tidak boleh kosong'
                ], ResponseInterface::HTTP_BAD_REQUEST);
            }

            $notes = $this->notesModel->searchNotes($keyword);
            
            return $this->respond([
                'status' => 'success',
                'message' => 'Data berhasil diambil',
                'data' => $notes,
                'total' => count($notes),
                'keyword' => $keyword
            ], ResponseInterface::HTTP_OK);
        } catch (\Exception $e) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Gagal mencari data: ' . $e->getMessage()
            ], ResponseInterface::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Helper method untuk response JSON
     */
    protected function respond($data, int $statusCode = 200)
    {
        return $this->response
            ->setStatusCode($statusCode)
            ->setContentType('application/json')
            ->setJSON($data);
    }
}