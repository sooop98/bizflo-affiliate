<?php

namespace App\Controllers\Contract;

use App\Controllers\BaseController;
use App\Services\ContractService;
use App\Models\ContractModel;
use App\Libraries\FileHandler;

class ContractController extends BaseController
{
    protected $contractService;

    public function __construct()
    {
        $this->contractService = new ContractService();
    }

    public function update($id)
    {
        $request = $this->request;
        $fileHandler = new FileHandler();

        $data = [
            'contract_type'     => $request->getPost('contract_type'),
            'contract_day'      => $request->getPost('contract_day'),
            'start_contract'    => $request->getPost('start_contract'),
            'end_contract'      => $request->getPost('end_contract'),
            'contract_month'    => $request->getPost('contract_month'),
            'contract_money'    => str_replace(',', '', $request->getPost('contract_money')),
            'payment_method'    => $request->getPost('payment_method'),
            'payment_day'       => $request->getPost('payment_day'),
            'payment_receipt'   => $request->getPost('payment_receipt'),
            'document_type'     => $request->getPost('document_type'),
            'sales_type'        => $request->getPost('sales_type'),
            'coalition_company' => $request->getPost('coalition_company'),
            'intro_money'       => str_replace(',', '', $request->getPost('intro_money')),
            'updated_at'        => date('Y-m-d H:i:s')
        ];

        // 파일 업로드 처리
        $file = $request->getFile('document_file');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $uploadedPath = $fileHandler->uploadFile(
                $file,
                'biz_no',
                ['jpg', 'jpeg', 'png', 'pdf'],
                2048
            );

            if ($uploadedPath === false) {
                return $this->response->setJSON(['success' => false, 'message' => '파일 업로드 실패']);
            }

           $data['document_file'] = $uploadedPath; 
        }

        $success = $this->contractService->updateContract($id, $data);

        return $this->response->setJSON(['success' => $success]);
    }

    public function register()
    {
        $request = $this->request;
        $fileHandler = new FileHandler();

        $model = new ContractModel();
        $contractModel = new ContractModel();
        $companyModel = new \App\Models\CompanyModel();

        $companyId = $request->getPost('company_id');
        $company = $companyModel->find($companyId);
        $companyNumber = $company['company_number'];

        $nextSeq = $contractModel->getNextContractSequenceForCompany($companyNumber);
        $contractId = $companyNumber . '-' . $nextSeq;

        $data = [
            'company_id'        => $companyId,
            'contract_id'       => $contractId,
            'contract_day'      => $request->getPost('contract_day'),
            'start_contract'    => $request->getPost('start_contract'),
            'end_contract'      => $request->getPost('end_contract'),
            'contract_month'    => $request->getPost('contract_month'),
            'contract_money'    => str_replace(',', '', $request->getPost('contract_money')),
            'payment_method'    => $request->getPost('payment_method'),
            'payment_day'       => $request->getPost('payment_day'),
            'payment_receipt'   => $request->getPost('payment_receipt'),
            'contract_type'     => $request->getPost('contract_type'),
            'document_type'     => $request->getPost('document_type'),
            'sales_type'        => $request->getPost('sales_type'),
            'coalition_company' => $request->getPost('coalition_company'),
            'intro_money'       => str_replace(',', '', $request->getPost('intro_money')),
            'created_at'        => date('Y-m-d H:i:s'),
        ];

        // ✅ 파일 업로드
        $file = $request->getFile('contract_file');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $uploadedPath = $fileHandler->uploadFile(
                $file,
                'biz_no',
                ['jpg', 'jpeg', 'png', 'pdf'],
                2048
            );

            if ($uploadedPath === false) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => '파일 업로드 실패'
                ]);
            }

            $data['document_file'] = $uploadedPath;
        }

        if ($model->insert($data)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => '계약이 등록되었습니다.',
                'contract_id' => $contractId,
            ]);
        }

        return $this->response->setJSON([
            'status' => 'error',
            'message' => '등록 실패',
            'errors' => $model->errors()
        ]);
    }


   public function get($contractId)
    {
        $model = new \App\Models\ContractModel();
        $data = $model->where('contract_id', $contractId)->first();

        if ($data) {
            return $this->response->setJSON([
                'status' => 'success',
                'data' => $data,
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => '계약 정보 없음',
            ]);
        }
    }

    public function end()
    {
        $request = $this->request;
        $contractModel = new ContractModel();
        $companyModel = new \App\Models\CompanyModel();
        $roomModel = new \App\Models\RoomModel();

        $companyId = $request->getPost('company_id');
        $company = $companyModel->find($companyId);
        $roomId = $company['room_id'] ?? null;

        $data = [
            'company_id'        => $companyId,
            'contract_day'      => $request->getPost('contract_day'),
            'start_contract'    => $request->getPost('start_contract'),
            'end_contract'      => $request->getPost('end_contract'),
            'contract_month'    => $request->getPost('contract_month'),
            'contract_money'    => str_replace(',', '', $request->getPost('contract_money')),
            'payment_method'    => $request->getPost('payment_method'),
            'payment_day'       => $request->getPost('payment_day'),
            'payment_receipt'   => $request->getPost('payment_receipt'),
            'document_type'     => $request->getPost('document_type'),
            'document_file'     => $request->getPost('document_file'),
            'sales_type'        => $request->getPost('sales_type'),
            'intro_money'       => str_replace(',', '', $request->getPost('intro_money')),
            'coalition_company' => $request->getPost('coalition_company'),
            'contract_type'     => 5, // 종료
            'end_reason'        => $request->getPost('end_reason'),
            'contract_id'       => $request->getPost('contract_id'),
            'created_at'        => date('Y-m-d H:i:s'),
        ];

        $contractModel->insert($data);

        // ✅ 상주 업체일 경우에만 후처리 실행
        if (!empty($roomId)) {
            // company_info 테이블의 room_id NULL 처리
            $companyModel->update($companyId, ['room_id' => null]);

            // room_info 테이블의 room_status 'E' 처리
            $roomModel->update($roomId, ['room_status' => 'E']);
        }

        return redirect()->back()->with('save_result', 'success');
    }


    // 계약 정보 삭제
    public function deleteContracts() 
    {
        $companyId = (int) $this->request->getPost('company_id');
        $ids = (array) $this->request->getPost('delete_ids');
        $userId = auth()->user()->id ?? null;
        $from      = (string) $this->request->getPost('from');

        if (!$userId || !$companyId) {
            return redirect()->back()->with('save_result', '잘못된 요청입니다');
        }

        $service = new ContractService();
        $result = $service->deleteContracts($companyId, $ids, (int)$userId);

        // ✅ 출처별 상세 페이지 라우팅
        switch ($from) {
            case 'reside':
                $detailUrl = site_url('company/reside-detail/' . $companyId);
                break;
            case 'virtual':
                $detailUrl = site_url('company/detail/' . $companyId);
                break;
            default:
                $detailUrl = site_url('company/detail/' . $companyId);
                break;
        }

        $msg = $result['message'] ?? ($result['success'] ? '삭제되었습니다.' : '삭제 실패');
        return redirect()
        ->to($detailUrl)
        ->with('delete_result', '선택한 계약이 삭제되었습니다.');
    } 

}
