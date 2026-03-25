<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\DocumentModel;
use App\Models\HardcopyModel;
use App\Models\RuasModel;
use App\Models\CriteriaModel;
use CodeIgniter\HTTP\ResponseInterface;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class DocumentController extends BaseController
{
    protected $documentModel;
    protected $ruasModel;
    protected $categoryModel;
    protected $hardcopyModel;
    protected $criteriaModel;

    public function __construct()
    {
        $this->documentModel = new DocumentModel();
        $this->ruasModel = new RuasModel();
        $this->categoryModel = new CategoryModel();
        $this->hardcopyModel = new HardcopyModel();
        $this->criteriaModel = new CriteriaModel();
    }

    public function index()
    {

        $ruas = $this->ruasModel->getAccessibleRuas($this->currentUser);
        $data = [
            'ruas' => $ruas,
            'places' => $ruas,
            'hardcopies' => $this->hardcopyModel->findAll()
        ];
        return view('document/index', $data);
    }

    public function getData()
    {
        $postData = $this->request->getPost();

        $draw = (int)($postData['draw'] ?? 1);
        $start = (int)($postData['start'] ?? 0);
        $length = (int)($postData['length'] ?? 10);
        $searchValue = $postData['search']['value'] ?? null;

        // Filter manual
        $ruas_id = $postData['ruas_id'] ?? null;
        $category_id = $postData['category_id'] ?? null;
        $criteria_id = $postData['criteria_id'] ?? null;
        $tags = $postData['tags'] ?? null;

        // Tambahan: ambil info kolom order dari datatables
        $orderColumnIndex = $postData['order'][0]['column'] ?? null;
        $orderDir = $postData['order'][0]['dir'] ?? 'asc';
        $columns = $postData['columns'] ?? [];

        $orderColumn = null;
        if ($orderColumnIndex !== null && isset($columns[$orderColumnIndex]['data'])) {
            $orderColumn = $columns[$orderColumnIndex]['data'];
        }

        // ==========================
        // 🔹 Role-based filtering
        // ==========================
        $ruasFilter = [];

        if ($this->currentUser['role'] === 'admin') {
            // Admin: semua dokumen
            $ruasFilter = null;
        } else {
            $userRuas = $this->ruasModel->find($this->currentUser['ruas_id']);
            if ($userRuas) {
                if ((int)$userRuas['divisi'] === 1) {
                    // Divisi: lihat semua ruas dengan divisi = 0 dan ruasnya sendiri
                    $ruasFilter = $this->ruasModel
                        ->select('id')
                        ->where('divisi', 0)
                        ->orWhere('id', $userRuas['id'])
                        ->findAll();
                    $ruasFilter = array_column($ruasFilter, 'id');
                } else {
                    // Ruas biasa: hanya ruasnya sendiri
                    $ruasFilter = [$userRuas['id']];
                }
            }
        }


        // Total records
        $totalRecords = $this->documentModel->countAllDocuments($ruasFilter);

        // Total filtered
        $totalRecordWithFilter = $this->documentModel->getFilteredCount($ruasFilter, $searchValue, $ruas_id, $category_id, $criteria_id, $tags);

        // Fetch records
        $records = $this->documentModel->getData($ruasFilter, $start, $length, $searchValue, $ruas_id, $category_id, $criteria_id, $tags, $orderColumn, $orderDir);

        $data = [];
        foreach ($records as $row) {
            $buttons = '
                <div style="display: flex; gap: 2px; justify-content: center;">
                    <button class="btn btn-xs btn-icon btn-icon-circle btn-primary btn-preview" 
                        data-id="' . esc($row['id']) . '" 
                        data-toggle="modal" 
                        data-target="#exampleModalReview-' . esc($row['id']) . '"
                        title="Preview Dokumen">
                        <i data-feather="eye" style="width: 15px;"></i>
                    </button>

                    <button class="btn btn-xs btn-icon btn-icon-circle btn-primary copy-preview-btn" 
                        data-id="' . esc($row['id']) . '" 
                        data-preview="' . base_url('preview/' . $row['link_eksternal']) . '"
                        title="Copy Link Preview">
                        <i data-feather="link-2" style="width: 15px;"></i>
                    </button>

                    <button class="btn btn-xs btn-icon btn-icon-circle btn-primary add-to-cart-btn" 
                        data-id="' . esc($row['id']) . '" 
                        data-filename="' . esc($row['filename']) . '">
                        <i data-feather="plus-circle" style="width: 15px;"></i>
                    </button>

                    <button class="btn btn-xs btn-icon btn-icon-circle btn-primary" 
                        id="moreDropdown-' . esc($row['id']) . '" 
                        data-toggle="dropdown" 
                        aria-haspopup="true" 
                        aria-expanded="false">
                        <i data-feather="more-horizontal" style="width: 15px;"></i>
                    </button>

                    <div class="dropdown-menu" aria-labelledby="moreDropdown-' . esc($row['id']) . '">
                        <button class="dropdown-item btn-detail" data-id="' . esc($row['id']) . '">Detail</button>
                        ';

            // 🔒 Validasi hak akses edit/delete
            if (
                $this->currentUser['role'] === 'admin' ||
                (isset($row['upload_by']) && $row['upload_by'] == $this->currentUser['id'])
            ) {
                $buttons .= '
                <div class="dropdown-divider"></div>
                <button class="dropdown-item btn-edit" data-id="' . esc($row['id']) . '">Edit</button>
                <button class="dropdown-item btn-delete" data-id="' . esc($row['id']) . '">Delete</button>';
            }

            $buttons .= '
                                </div>
                            </div>
                        ';
            $data[] = [
                'action' => $buttons,
                'subject' => $row['subject'],
                'filename' => $row['filename'],
                'filetype' => $row['filetype'],
                'ruas_name' => $row['ruas_name'],
                'document_date' => $row['document_date'],
                'filesize' => $row['filesize'],
            ];
        }

        $response = [
            "draw" => intval($draw),
            "recordsTotal" => $totalRecords,
            "recordsFiltered" => $totalRecordWithFilter,
            "data" => $data,
        ];

        return $this->response->setJSON($response);
    }

    public function previewPane($id)
    {
        $document = $this->documentModel->find($id);

        if (!$document) {
            return $this->response->setStatusCode(404)->setBody('Document not found');
        }

        // Tentukan path file
        $code = $document['document_code'];
        $parts = explode('/', trim($code, '/'));
        $middle = array_slice($parts, 1, -1);
        $result = implode('/', $middle);
        $filename = basename($document['filename']);
        $path = 'uploads/' . $result . '/' . $filename;

        $data = [
            'document' => $document,
            'path' => $path
        ];

        // Pilih template berdasarkan tipe file
        return view('document/_preview', $data);
    }

    public function detail($id)
    {
        $document = $this->documentModel->getDataDetail($id);

        if (!$document) {
            return $this->response->setStatusCode(404)->setBody('Document not found');
        }

        $data = [
            'document' => $document
        ];

        return view('document/_detail', $data);
    }

    public function edit($id)
    {
        $document = $this->documentModel->getDataDetail($id);

        if (!$document) {
            return $this->response->setStatusCode(404)->setBody('Document not found');
        }

        $places = $this->ruasModel->getAccessibleRuas($this->currentUser);
        $categories = $this->categoryModel->getCategoryHierarchy();
        $hardcopies = $this->hardcopyModel->findAll();

        $data = [
            'document' => $document,
            'places' => $places,
            'categories' => $categories,
            'hardcopies' => $hardcopies,
        ];

        return view('document/_edit', $data);
    }




    // public function index()
    // {
    //     // Get filters from query parameters
    //     $getParams = $this->request->getGet();

    //     $ruasFilter     = $getParams['ruas_filter'] ?? null;
    //     $categoryFilter = $getParams['category_filter'] ?? null;
    //     $criteriaFilter = $getParams['criteria_filter'] ?? null;


    //     if ($getParams['tags_filter'] ?? null) {
    //         if (is_array($getParams['tags_filter'])) {
    //             $tagsFilter = $getParams['tags_filter'];
    //         } else {
    //             $tagsFilter = $getParams['tags_filter'];
    //         }
    //     } else {
    //         $tagsFilter = null;
    //     }

    //     // Determine user's akses level for places
    //     $ruasDivisiIds = array_column(
    //         $this->ruasModel->where('divisi', 1)->findAll(),
    //         'id'
    //     );

    //     if (
    //         $this->currentUser['role'] == 'admin' ||
    //         in_array($this->currentUser['ruas_id'], $ruasDivisiIds)
    //     ) {
    //         $ruas = 'all';
    //     } else {
    //         $ruas = $this->currentUser['ruas_id'];
    //     }


    //     $documents = $this->documentModel->where('tbl_document.is_deleted', 0)->getWithRelations($ruas, $ruasFilter, $categoryFilter, $criteriaFilter, $tagsFilter);
    //     $places = $this->ruasModel->getRuasOptions($ruas);
    //     $categories = $this->categoryModel->getCategoryHierarchy();
    //     $hardcopies = $this->hardcopyModel->findAll();

    //     $data = [
    //         'documents' => $documents,
    //         'places' => $places,
    //         'categories' => $categories,
    //         'hardcopies' => $hardcopies
    //     ];

    //     return view('document/index', $data);
    // }
    // Note: legacy store() removed — uploads are handled via chunked endpoints (uploadChunk/uploadComplete).

    public function checkDuplicate()
    {
        $json = $this->request->getJSON(true); // ✅ baca JSON body
        $filenames = $json['filenames'] ?? [];

        if (empty($filenames)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Filenames required'
            ])->setStatusCode(400);
        }

        $duplicates = [];
        foreach ($filenames as $filename) {
            $exists = $this->documentModel
                ->where('filename', $filename)
                ->where('is_deleted !=', 1)
                ->first();

            if ($exists) {
                $duplicates[] = $filename;
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'duplicates' => $duplicates
        ]);
    }



    /**
     * Endpoint to receive chunk uploads from Resumable.js
     */
    public function uploadChunk()
    {
        // Ensure writable tmp dir
        $tmpBase = WRITEPATH . 'uploads_tmp' . DIRECTORY_SEPARATOR;
        if (!is_dir($tmpBase)) {
            mkdir($tmpBase, 0755, true);
        }

        // Resumable.js sends params either as GET (test chunk) or POST (upload chunk)
        $request = $this->request;
        $paramsGet = $request->getGet();
        $paramsPost = $request->getPost();

        // Merge, prefer POST over GET
        $params = array_merge($paramsGet ?? [], $paramsPost ?? []);

        // Accept a few possible identifier names that Resumable or clients may send
        $identifier = $params['resumableIdentifier'] ?? $params['uniqueIdentifier'] ?? $params['resumableFileIdentifier'] ?? null;
        $chunkNumber = $params['resumableChunkNumber'] ?? $params['chunkNumber'] ?? null;

        // Sanitize identifier for filesystem usage
        if ($identifier) {
            $identifier = preg_replace('/[^A-Za-z0-9_\-]/', '_', (string) $identifier);
        }

        // Accept GET check for existing chunk
        if ($this->request->getMethod() === 'get') {
            if (!$identifier || !$chunkNumber) {
                return $this->response->setStatusCode(400);
            }
            $chunkPath = $tmpBase . $identifier . DIRECTORY_SEPARATOR . 'chunk_' . $chunkNumber;
            if (file_exists($chunkPath)) {
                return $this->response->setStatusCode(200);
            }
            return $this->response->setStatusCode(204);
        }

        // POST -> receive chunk
        $file = $this->request->getFile('file');
        if (!$file || !$file->isValid()) {
            return $this->response->setJSON(['success' => false, 'message' => 'No chunk uploaded'])->setStatusCode(400);
        }

        $tmpDir = $tmpBase . $identifier . DIRECTORY_SEPARATOR;
        if (!is_dir($tmpDir)) mkdir($tmpDir, 0755, true);

        $chunkPath = $tmpDir . 'chunk_' . $chunkNumber;
        try {
            $file->move($tmpDir, 'chunk_' . $chunkNumber);
        } catch (\Exception $e) {
            log_message('error', 'Chunk move failed: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Chunk move failed'])->setStatusCode(500);
        }

        return $this->response->setJSON(['success' => true]);
    }

    /**
     * Assemble chunks into final file and store metadata using existing store logic.
     * Expects JSON body with resumableIdentifier, resumableFilename, place, category, criteria
     */
    public function uploadComplete()
    {

        $body = $this->request->getJSON(true);
        if (!$body) return $this->response->setJSON(['success' => false, 'message' => 'Invalid request'])->setStatusCode(400);

        // Accept multiple possible identifier names from client
        $identifier = $body['resumableIdentifier'] ?? $body['uniqueIdentifier'] ?? $body['resumableFileIdentifier'] ?? null;
        $filename = $body['resumableFilename'] ?? $body['fileName'] ?? null;
        $placeId = $body['place'] ?? null;
        $categoryId = $body['category'] ?? null;
        $criteriaId = $body['criteria'] ?? null;
        $hardcopy = $body['hardcopy'] ?? null;
        $description = $body['description'] ?? null;
        $tags = $body['tags'] ?? [];
        $subject = $body['subject'] ?? 'No Subject';
        $position = $body['position'] ?? null;

        if (!$identifier || !$filename) {
            return $this->response->setJSON(['success' => false, 'message' => 'Missing params'])->setStatusCode(400);
        }

        // sanitize identifier to match uploadChunk behavior
        $identifier = preg_replace('/[^A-Za-z0-9_\-]/', '_', (string) $identifier);

        $tmpBase = WRITEPATH . 'uploads_tmp' . DIRECTORY_SEPARATOR;
        $tmpDir = $tmpBase . $identifier . DIRECTORY_SEPARATOR;
        if (!is_dir($tmpDir)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Chunks not found'])->setStatusCode(404);
        }

        // Determine target dir based on place/category/criteria (reuse logic from store)
        $place = $this->ruasModel->find($placeId);
        $category = $this->categoryModel->find($categoryId);
        $criteria = $this->criteriaModel->find($criteriaId);

        $placeInitial = $place ? ($place['initial'] ?? '') : 'place';
        $categoryCode = $category ? ($category['category_code'] ?? '') : 'category';
        $criteriaCode = $criteria ? ($criteria['criteria_code'] ?? '') : 'criteria';

        $baseUploadDir = FCPATH . 'uploads' . DIRECTORY_SEPARATOR;
        $targetDir = $baseUploadDir
            . $placeInitial . DIRECTORY_SEPARATOR
            . $categoryCode . DIRECTORY_SEPARATOR
            . $criteriaCode . DIRECTORY_SEPARATOR;
        if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);

        // Assemble chunks in numeric order
        $chunks = glob($tmpDir . 'chunk_*');
        if (!$chunks) return $this->response->setJSON(['success' => false, 'message' => 'No chunks found'])->setStatusCode(404);

        // Sort chunks by chunk number
        usort($chunks, function ($a, $b) {
            $na = (int) str_replace('chunk_', '', basename($a));
            $nb = (int) str_replace('chunk_', '', basename($b));
            return $na <=> $nb;
        });

        // Build safe unique final filename
        $finalPath = $targetDir . $filename;

        $out = fopen($finalPath, 'ab');
        if (!$out) return $this->response->setJSON(['success' => false, 'message' => 'Cannot open final file for writing'])->setStatusCode(500);

        foreach ($chunks as $chunkFile) {
            $in = fopen($chunkFile, 'rb');
            if ($in) {
                while (!feof($in)) {
                    $buffer = fread($in, 1048576);
                    fwrite($out, $buffer);
                }
                fclose($in);
            }
        }
        fclose($out);
        clearstatcache(true, $finalPath);

        // cleanup chunks
        foreach ($chunks as $c) @unlink($c);
        @rmdir($tmpDir);

        // Validate file type: allow pdf, jpg, jpeg, png, xls, xlsx, mp4
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $realMime = $finfo ? finfo_file($finfo, $finalPath) : null;
        if ($finfo) finfo_close($finfo);

        $finalExt = strtolower(pathinfo($finalPath, PATHINFO_EXTENSION));
        $allowedExts = ['pdf', 'jpg', 'jpeg', 'png', 'xls', 'xlsx', 'mp4'];
        $allowedMimes = [
            'application/pdf',
            'image/jpeg',
            'image/png',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'video/mp4',
            // some servers report binary for certain xls/xlsx uploads
            'application/octet-stream'
        ];

        $okByExt = in_array($finalExt, $allowedExts, true);
        $okByMime = $realMime && in_array($realMime, $allowedMimes, true);

        if (! $okByExt && ! $okByMime) {
            @unlink($finalPath);
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid file type: ' . ($realMime ?? $finalExt) . '. Allowed: ' . implode(', ', $allowedExts)])->setStatusCode(400);
        }

        // Insert metadata to DB
        $str_code = "0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz";
        $id_code = substr(str_shuffle($str_code), 0, 8);
        $document_code =  'PBG/' . $placeInitial . '/'
            . $categoryCode . '/'
            . $criteriaCode . '/'
            . substr(str_shuffle($str_code), 0, 8);
        $link_eksternal = substr(str_shuffle($str_code), 0, 8);


        $data = [
            'id' => $id_code,
            'subject' => $subject,
            'filename' => $filename,
            'ruas_id' => $placeId,
            'category_id' => $categoryId,
            'criteria_id' => $criteriaId,
            'document_code' => $document_code,
            'description' => $description,
            'position' => $position,
            'tags' => $tags ? implode(',', $tags) : null,
            'upload_by' => $this->currentUser ? $this->currentUser['id'] : null,
            'filesize' => filesize($finalPath),
            'filetype' => $finalExt,
            'upload_date' => date('Y-m-d H:i:s'),
            'hardcopy_id' => $hardcopy,
            'link_eksternal' => $link_eksternal,
            'document_date' => date('Y-m-d', strtotime($body['document_date'] ?? 'now')),
            'can_download' => 1,
            'can_view' => 1,
            'is_deleted' => 0,
        ];

        $this->documentModel->insert($data);

        return $this->response->setJSON(['success' => true, 'path' => $data['filename']]);
    }

    // public function edit($id)
    // {

    //     $previousUrl = $this->request->getServer('HTTP_REFERER');

    //     session()->set('previous_document_url', $previousUrl);

    //     // dd($previousUrl);

    //     $document = $this->documentModel->find($id);
    //     if (!$document) {
    //         return redirect()->back()->with('error', 'Document not found.');
    //     }

    //     $places = $this->ruasModel->where('initial !=', 'ALL')->where('divisi !=', 1)->orderBy('name', 'ASC')->findAll();
    //     $categories = $this->categoryModel->getCategoryHierarchy();
    //     $criteriaList = $this->criteriaModel->where('category_id', $document['category_id'])->orderBy('CAST(criteria_code AS UNSIGNED)', 'ASC')->findAll();
    //     $hardcopies = $this->hardcopyModel->findAll();
    //     $tags = $document['tags'] ? explode(',', $document['tags']) : [];

    //     $data = [
    //         'document' => $document,
    //         'places' => $places,
    //         'categories' => $categories,
    //         'criteriaList' => $criteriaList,
    //         'hardcopies' => $hardcopies,
    //         'tags' => $tags,
    //         'previousUrl' => $previousUrl
    //     ];

    //     return view('document/edit', $data);
    // }

    public function update($id)
    {
        $document = $this->documentModel->find($id);
        if (!$document) {
            return redirect()->back()->with('error', 'Document not found.');
        }

        // $rules = [
        //     'subject' => 'required|max_length[255]',
        //     'place' => 'required|integer',
        //     'category' => 'required|integer',
        //     'criteria' => 'required|integer',
        //     'hardcopy' => 'permit_empty|integer',
        //     'description' => 'permit_empty|max_length[1000]',
        //     'tags' => 'permit_empty',
        //     'position' => 'permit_empty|integer',
        // ];

        // if (!$this->validate($rules)) {
        //     return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        // }

        $subject = $this->request->getPost('subject');
        $placeId = $this->request->getPost('ruas_id');
        $categoryId = $this->request->getPost('category');
        $criteriaId = $this->request->getPost('criteria');
        $hardcopy = $this->request->getPost('hardcopy');
        $description = $this->request->getPost('description');
        $tags = $this->request->getPost('tags');
        $position = $this->request->getPost('position');
        $document_date = $this->request->getPost('document_date');

        // Prepare tags as space-separated string
        $tagsStr = is_array($tags) ? implode(' ', array_map('trim', $tags)) : null;

        // --- File rename/move logic ---
        // Determine old and new directories based on old record and posted values
        $oldPlace = $this->ruasModel->find($document['ruas_id']);
        $oldCategory = $this->categoryModel->find($document['category_id']);
        $oldCriteria = $this->criteriaModel->find($document['criteria_id']);

        $newPlace = $this->ruasModel->find($placeId);
        $newCategory = $this->categoryModel->find($categoryId);
        $newCriteria = $this->criteriaModel->find($criteriaId);

        $oldRelPath = 'uploads/' . ($oldPlace['initial'] ?? 'place') . '/' . ($oldCategory['category_code'] ?? 'category') . '/' . ($oldCriteria['criteria_code'] ?? 'criteria') . '/';
        $newRelPath = 'uploads/' . ($newPlace['initial'] ?? 'place') . '/' . ($newCategory['category_code'] ?? 'category') . '/' . ($newCriteria['criteria_code'] ?? 'criteria') . '/';

        $oldFullDir = FCPATH . $oldRelPath;
        $newFullDir = FCPATH . $newRelPath;

        // ensure new directory exists
        if (!is_dir($newFullDir)) {
            if (!mkdir($newFullDir, 0755, true) && !is_dir($newFullDir)) {
                return redirect()->back()->with('error', 'Failed to create target directory for file.');
            }
        }

        // Build sanitized new filename using posted filename base + original extension
        $requestedBase = $this->request->getPost('filename');
        $originalExt = pathinfo($document['filename'], PATHINFO_EXTENSION);

        $candidateName = $requestedBase . '.' . $originalExt;
        $candidatePath = $newFullDir . $candidateName;

        // If target exists, append numeric suffix until unique
        $suffix = 1;
        while (file_exists($candidatePath) && $candidateName !== $document['filename']) {
            $candidateName = $requestedBase .  '.' . $originalExt;
            $candidatePath = $newFullDir . $candidateName;
        }

        // Attempt to move/rename file only if location or name changes
        $oldFilePath = $oldFullDir . $document['filename'];
        if ($candidateName !== $document['filename'] || $newFullDir !== $oldFullDir) {
            if (is_file($oldFilePath)) {
                if (!@rename($oldFilePath, $candidatePath)) {
                    // try copy+unlink as fallback
                    if (!@copy($oldFilePath, $candidatePath) || !@unlink($oldFilePath)) {
                        return redirect()->back()->with('error', 'Failed to move/rename file on disk.');
                    }
                }
            } else {
                // old file missing; continue but warn user
                // You may want to handle this differently (e.g., fail or mark missing)
            }
        }

        $document_code =  'PBG/' . ($newPlace['initial'] ?? 'place') . '/'
            . ($newCategory['category_code'] ?? 'category') . '/'
            . ($newCriteria['criteria_code'] ?? 'criteria') . '/'
            . substr(str_shuffle("0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz"), 0, 8);

        // Prepare DB update with new filename and other metadata
        $data = [
            'filename' => $candidateName,
            'subject' => $subject,
            'document_code' => $document_code,
            'ruas_id' => $placeId,
            'category_id' => $categoryId,
            'criteria_id' => $criteriaId,
            'hardcopy_id' => $hardcopy,
            'description' => $description,
            'tags' => $tagsStr,
            'position' => $position,
            'document_date' => date('Y-m-d', strtotime($document_date)),
        ];

        $this->documentModel->update($id, $data);

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => true, 'message' => 'Document updated successfully.']);
        }
    }

    public function delete($id)
    {
        $document = $this->documentModel->find($id);

        if (!$document) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => 'Document not found.']);
            }
            return redirect()->back()->with('error', 'Document not found.');
        }

        // Soft delete: set is_deleted flag
        $this->documentModel->update($id, ['is_deleted' => 1]);

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => true, 'message' => 'Document deleted successfully.']);
        }
    }

    public function deletePermanently($id)
    {
        $document = $this->documentModel->find($id);
        if (!$document) {
            return redirect()->back()->with('error', 'Document not found.');
        }

        // Build file path
        $place = $this->ruasModel->find($document['ruas_id']);
        $category = $this->categoryModel->find($document['category_id']);
        $criteria = $this->criteriaModel->find($document['criteria_id']);

        $relativePath = 'uploads/' . ($place['initial'] ?? 'place') . '/' . ($category['category_code'] ?? 'category') . '/' . ($criteria['criteria_code'] ?? 'criteria') . '/' . $document['filename'];
        $filesystemPath = FCPATH . $relativePath;

        // Delete file if exists
        if (is_file($filesystemPath)) {
            @unlink($filesystemPath);
        }

        // Remove DB record
        $this->documentModel->delete($id);

        return redirect()->back()->with('success', 'Document permanently deleted.');
    }

    public function deleteAll()
    {
        $documents = $this->documentModel->where('is_deleted', 1)->findAll();

        if (!$documents) {
            return redirect()->back()->with('error', 'Tidak ada dokumen yang bisa dihapus.');
        }

        foreach ($documents as $document) {
            $place = $this->ruasModel->find($document['ruas_id']);
            $category = $this->categoryModel->find($document['category_id']);
            $criteria = $this->criteriaModel->find($document['criteria_id']);

            $relativePath = 'uploads/' .
                ($place['initial'] ?? 'place') . '/' .
                ($category['category_code'] ?? 'category') . '/' .
                ($criteria['criteria_code'] ?? 'criteria') . '/' .
                $document['filename'];

            $filesystemPath = FCPATH . $relativePath;

            if (is_file($filesystemPath)) {
                @unlink($filesystemPath);
            }

            $this->documentModel->delete($document['id']);
        }

        return redirect()->back()->with('success', 'Semua dokumen berhasil dihapus permanen.');
    }

    /**
     * Batch download multiple documents as a zip.
     * Expects JSON body: { ids: ["id1","id2",...] }
     */
    public function batchDownload()
    {
        $body = $this->request->getJSON(true);
        if (! $body || empty($body['ids']) || ! is_array($body['ids'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request'])->setStatusCode(400);
        }

        $ids = $body['ids'];

        // Collect file paths
        $files = [];
        foreach ($ids as $id) {
            $doc = $this->documentModel->find($id);
            if (! $doc) continue;
            $place = $this->ruasModel->find($doc['ruas_id']);
            $category = $this->categoryModel->find($doc['category_id']);
            $criteria = $this->criteriaModel->find($doc['criteria_id']);

            // Build filesystem path and archive path (folder hierarchy inside zip)
            $rel = 'uploads/' . ($place['initial'] ?? 'place') . '/' . ($category['category_code'] ?? 'category') . '/' . ($criteria['criteria_code'] ?? 'criteria') . '/' . $doc['filename'];
            $path = FCPATH . $rel;
            if (is_file($path)) {
                // sanitize folder names for zip entries
                $placeSafe = $place['initial'] ?? 'place';
                $categorySafe = $category['category_code'] ?? 'category';
                $criteriaSafe = $criteria['criteria_code'] ?? 'criteria';
                $archiveName = $placeSafe . '/' . $categorySafe . '/' . $criteriaSafe . '/' . $doc['filename'];
                $files[] = ['path' => $path, 'archiveName' => $archiveName];
            }
        }

        if (empty($files)) {
            return $this->response->setJSON(['success' => false, 'message' => 'No files found'])->setStatusCode(404);
        }

        // Create temporary zip
        $tmpDir = WRITEPATH . 'tmp' . DIRECTORY_SEPARATOR;
        if (! is_dir($tmpDir)) mkdir($tmpDir, 0755, true);
        $zipName = 'documents_' . time() . '_' . bin2hex(random_bytes(4)) . '.zip';
        $zipPath = $tmpDir . $zipName;

        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE) !== true) {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to create zip'])->setStatusCode(500);
        }

        foreach ($files as $f) {
            // Add file under folder hierarchy inside the zip (archiveName)
            $zip->addFile($f['path'], $f['archiveName']);
        }
        $zip->close();

        // Stream zip back (use chunked output to avoid loading whole file into memory)
        if (! is_file($zipPath)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Zip creation failed'])->setStatusCode(500);
        }

        $filesize = filesize($zipPath);

        // Prevent PHP from compressing output (which would break Content-Length)
        @ini_set('zlib.output_compression', '0');
        // Allow the script to run until the transfer completes and ignore user aborts
        @ignore_user_abort(true);
        @set_time_limit(0);

        // Clear any output buffering to prevent corrupting the download
        while (ob_get_level()) {
            @ob_end_clean();
        }

        // Send robust headers for file download
        header('Content-Description: File Transfer');
        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="' . basename($zipName) . '"');
        header('Content-Transfer-Encoding: binary');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . $filesize);

        // Read and output the file in chunks
        $chunkSize = 1024 * 1024; // 1MB
        $handle = fopen($zipPath, 'rb');
        if ($handle === false) {
            @unlink($zipPath);
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to open zip for streaming'])->setStatusCode(500);
        }

        // Send the file content
        while (!feof($handle)) {
            $buffer = fread($handle, $chunkSize);
            echo $buffer;
            // flush must be called to ensure client receives chunks
            @flush();
            @ob_flush();
            if (connection_status() !== CONNECTION_NORMAL) {
                break; // client disconnected
            }
        }
        fclose($handle);

        // remove temporary zip
        @unlink($zipPath);

        // Terminate execution to avoid CI adding additional output
        exit;
    }

    public function exportExcel()
    {
        helper('filesize');

        $json = $this->request->getJSON(true);
        $ids = $json['ids'] ?? [];

        if (empty($ids)) {
            return $this->response->setJSON(['error' => 'No document IDs provided'])
                ->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST);
        }

        // Ambil data dokumen
        $documents = $this->documentModel
            ->whereIn('id', $ids)
            ->findAll();

        if (empty($documents)) {
            return $this->response->setJSON(['error' => 'Documents not found'])
                ->setStatusCode(ResponseInterface::HTTP_NOT_FOUND);
        }

        // 🔹 Ambil semua ID relasi untuk batch query
        $ruasIds = array_column($documents, 'ruas_id');
        $categoryIds = array_column($documents, 'category_id');
        $criteriaIds = array_column($documents, 'criteria_id');
        $hardcopyIds = array_column($documents, 'hardcopy_id');

        // 🔹 Ambil semua data relasi sekaligus
        $places    = $this->ruasModel->whereIn('id', $ruasIds)->findAll();
        $categories = $this->categoryModel->whereIn('id', $categoryIds)->findAll();
        $criterias  = $this->criteriaModel->whereIn('id', $criteriaIds)->findAll();
        $hardcopies = $this->hardcopyModel->whereIn('id', $hardcopyIds)->findAll();

        // 🔹 Ubah jadi associative array untuk akses cepat
        $placeMap = array_column($places, 'name', 'id');
        $categoryMap = array_column($categories, 'name', 'id');
        $criteriaMap = array_column($criterias, 'name', 'id');
        $hardcopyMap = array_column($hardcopies, 'name', 'id');

        // 🔹 Buat spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Documents Cart');

        // Header
        $headers = ['Subject', 'Filename', 'Document Date', 'Filesize', 'Place', 'Category', 'Criteria', 'Hardcopy', 'Position', 'URL'];
        $sheet->fromArray($headers, null, 'A1');

        // 🔹 Styling untuk header
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'] // warna font putih
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4F81BD'] // warna latar (biru tua)
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ];

        // Terapkan gaya ke header (A1 sampai J1)
        $sheet->getStyle('A1:J1')->applyFromArray($headerStyle);

        // Isi data
        $row = 2;
        foreach ($documents as $doc) {
            $sheet->setCellValue("A{$row}", $doc['subject']);
            $sheet->setCellValue("B{$row}", $doc['filename']);
            $sheet->setCellValue("C{$row}", $doc['document_date']);
            $sheet->setCellValue("D{$row}", formatFileSize($doc['filesize']));
            $sheet->setCellValue("E{$row}", $placeMap[$doc['ruas_id']] ?? '-');
            $sheet->setCellValue("F{$row}", $categoryMap[$doc['category_id']] ?? '-');
            $sheet->setCellValue("G{$row}", $criteriaMap[$doc['criteria_id']] ?? '-');
            $sheet->setCellValue("H{$row}", $hardcopyMap[$doc['hardcopy_id']] ?? '-');
            $sheet->setCellValue("I{$row}", $doc['position']);
            $sheet->setCellValue("J{$row}", base_url('preview/') . $doc['link_eksternal']);
            $row++;
        }

        // Auto size semua kolom
        foreach (range('A', 'J') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Output ke browser
        $writer = new Xlsx($spreadsheet);
        $filename = 'documents_cart_' . date('Y-m-d_His') . '.xlsx';

        // Simpan hasil spreadsheet ke buffer
        ob_start();
        $writer->save('php://output');
        $excelOutput = ob_get_clean();

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment;filename="' . $filename . '"')
            ->setHeader('Cache-Control', 'max-age=0')
            ->setBody($excelOutput);
    }
}
