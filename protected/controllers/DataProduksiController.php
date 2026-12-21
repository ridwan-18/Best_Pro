<?php

namespace app\controllers;

use Yii;
use app\models\User;
use app\models\Batch;
use app\models\Member;
use app\models\Personal;
use app\models\Policy;
use app\models\Partner;
use app\models\Quotation;
use app\models\QuotationCommission;
use app\models\QuotationProduct;
use app\models\QuotationRate;
use app\models\ProductEm;
use app\models\Product;
use app\models\Billing;
use app\models\PeriodType;
use app\models\ProductRateType;
use app\models\QuotationTc;
use app\models\QuotationUwLimit;
use app\models\RateType;
use app\models\Utils;
use app\models\Signature;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\data\Pagination;
use yii\web\UploadedFile;
use Da\QrCode\QrCode;
use yii\helpers\Url;
use app\models\BatchByPeserta;
use app\models\map_member_dokumen_medis;
use app\models\Cabang;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// require_once(
     // dirname(__FILE__) . '/../extensions/phpspreadsheet/vendor/autoload.php'
// );

// require_once __DIR__ . '/../extensions/vendor/autoload.php';
/**
 * MemberController implements the CRUD actions for BatchByPeserta model.
 
 
 */
 
 require_once __DIR__ . '/fpdf.php';
class DataProduksiController  extends Controller
{
	/**
	 * @inheritDoc
	 */
	public function behaviors()
	{
		return array_merge(
			parent::behaviors(),
			[
				'verbs' => [
					'class' => VerbFilter::class,
					'actions' => [
						'delete' => ['POST'],
					],
				],
			]
		);
	}
	

	/**
	 * Lists all Member models.
	 *
	 * @return string
	 */
	public function actionIndex()
	{
		if (
			Yii::$app->user->isGuest
			|| !User::findIdentityByAccessToken(Yii::$app->user->identity->access_token)
		) {
			return $this->goHome();
		}

		$paramsGetAllProduksi = [
			'status' => Yii::$app->request->get('status', []),
			'batch_no' => Yii::$app->request->get('batch_no'),
			'start_date' => Yii::$app->request->get('start_date'),
			'end_date' => Yii::$app->request->get('end_date'),
			'id_loan' => Yii::$app->request->get('id_loan'),
			'nama_kantor' => Yii::$app->request->get('nama_kantor'),
			'approve' => Yii::$app->request->get('approve'),
			'nama' => Yii::$app->request->get('nama'),
			
		];

		$totalModel = BatchByPeserta::countAllDataproduksi($paramsGetAllProduksi);

		$pagination = new Pagination([
			'totalCount' => $totalModel,
			'pageSize' => BatchByPeserta::PAGE_SIZE,
			'pageSizeParam' => false,
		]);

		$paramsGetAllProduksi = array_merge($paramsGetAllProduksi, [
			'offset' => $pagination->offset,
			'limit' => $pagination->limit,
			'sort' => SORT_DESC,
		]);

		$models = BatchByPeserta::getAllProductionParticipant($paramsGetAllProduksi);
		
		$members = Member::getAll([
			'policy_no' => $models->policy_no,
			'batch_no' => $models->batch_no,
		]);

		return $this->render('index', [
			'models' => $models,
			'pagination' => $pagination,
			'members' => $members,
		]);
	}

	public function actionTemplate()
	{
		if (
			Yii::$app->user->isGuest
			|| !User::findIdentityByAccessToken(Yii::$app->user->identity->access_token)
		) {
			return $this->goHome();
		}

		$objPHPExcel = new \PHPExcel();
		$objPHPExcel->getActiveSheet()->getPageSetup()->setOrientation(\PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
		$objPHPExcel->getActiveSheet()->getPageSetup()->setPaperSize(\PHPExcel_Worksheet_PageSetup::PAPERSIZE_FOLIO);

		$objPHPExcel->getActiveSheet()->setCellValue('A1', 'No');
		$objPHPExcel->getActiveSheet()->setCellValue('B1', 'Branch');
		$objPHPExcel->getActiveSheet()->setCellValue('C1', 'ID Coas');
		$objPHPExcel->getActiveSheet()->setCellValue('D1', 'Name');
		$objPHPExcel->getActiveSheet()->setCellValue('E1', 'Member No');
		$objPHPExcel->getActiveSheet()->setCellValue('F1', 'Date of Birth');
		$objPHPExcel->getActiveSheet()->setCellValue('G1', 'Entry Age');
		$objPHPExcel->getActiveSheet()->setCellValue('H1', 'Gender');
		$objPHPExcel->getActiveSheet()->setCellValue('I1', 'Term Month');
		$objPHPExcel->getActiveSheet()->setCellValue('J1', 'Start Date');
		$objPHPExcel->getActiveSheet()->setCellValue('K1', 'End Date');
		$objPHPExcel->getActiveSheet()->setCellValue('L1', 'Sum Insured');
		$objPHPExcel->getActiveSheet()->setCellValue('M1', 'PK No');
		$objPHPExcel->getActiveSheet()->setCellValue('N1', 'Account No');
		$objPHPExcel->getActiveSheet()->setCellValue('O1', 'Bank Branch');
		$objPHPExcel->getActiveSheet()->setCellValue('P1', 'Branch Code');
		$objPHPExcel->getActiveSheet()->setCellValue('Q1', 'Identity No');
		$objPHPExcel->getActiveSheet()->setCellValue('R1', 'Email');
		$objPHPExcel->getActiveSheet()->setCellValue('S1', 'Phone');
		$objPHPExcel->getActiveSheet()->setCellValue('T1', 'Address');
		$objPHPExcel->getActiveSheet()->setCellValue('U1', 'City');
		$objPHPExcel->getActiveSheet()->setCellValue('V1', 'Province');

		$objPHPExcel->getActiveSheet()->getComment('D1')->getText()->createTextRun('Name cannot be blank');
		$objPHPExcel->getActiveSheet()->getStyle('D1')->getFont()->setBold(true);
		$objPHPExcel->getActiveSheet()->getComment('F1')->getText()->createTextRun('Set Format Cell to date');
		$objPHPExcel->getActiveSheet()->getStyle('F1')->getFont()->setBold(true);
		$objPHPExcel->getActiveSheet()->getStyle('F:F')->getNumberFormat()->setFormatCode('yyyy-mm-dd');
		$objPHPExcel->getActiveSheet()->getComment('J1')->getText()->createTextRun('Set Format Cell to date');
		$objPHPExcel->getActiveSheet()->getStyle('J1')->getFont()->setBold(true);
		$objPHPExcel->getActiveSheet()->getStyle('J:J')->getNumberFormat()->setFormatCode('yyyy-mm-dd');
		$objPHPExcel->getActiveSheet()->getComment('K1')->getText()->createTextRun('Set Format Cell to date');
		$objPHPExcel->getActiveSheet()->getStyle('K1')->getFont()->setBold(true);
		$objPHPExcel->getActiveSheet()->getStyle('K:K')->getNumberFormat()->setFormatCode('yyyy-mm-dd');
		$objPHPExcel->getActiveSheet()->getComment('L1')->getText()->createTextRun('Sum Insured must be a number');
		$objPHPExcel->getActiveSheet()->getStyle('L1')->getFont()->setBold(true);

		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="member-template.xlsx"');
		header('Cache-Control: max-age=0');
		$objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, "Excel2007");
		$objWriter->save('php://output');
		exit;
	}

	public function actionPrint($id)
	{
		if (
			Yii::$app->user->isGuest
			|| !User::findIdentityByAccessToken(Yii::$app->user->identity->access_token)
		) {
			return $this->goHome();
		}

		$this->layout = '/print';

		$memberStatus = Yii::$app->request->get('member_status');

		$batch = Batch::findOne(['id' => $id]);
		$policy = Policy::findOne(['policy_no' => $batch->policy_no]);
		$quotation = Quotation::findOne(['id' => $policy->quotation_id]);
		$partner = Partner::findOne(['id' => $quotation->partner_id]);
		$quotationProduct = QuotationProduct::findOne(['quotation_id' => $policy->quotation_id]);
		$product = Product::findOne(['id' => $quotationProduct->product_id]);

		$members = Member::getAll([
			'policy_no' => $batch->policy_no,
			'batch_no' => $batch->batch_no,
			'member_status' => $memberStatus,
		]);

		$totalMember = Member::countAll([
			'policy_no' => $batch->policy_no,
			'batch_no' => $batch->batch_no,
			'member_status' => $memberStatus,
		]);

		$signature = Signature::findOne(['id' => 1]);

		$qrCodeFilename = 'policy-' . $id . '.png';
		$qrCode = (new QrCode(Url::base(true) . '/member/print-signature/?id=' . $id . '&member_status=' . $memberStatus))
			->setSize(75)
			->setMargin(5);
		$qrCode->writeFile(\Yii::getAlias('@webroot') . '/uploads/signature/' . $qrCodeFilename);
		$qrCodeUrl = Url::base() . Signature::PICTURE_PATH . $qrCodeFilename;

		$page = 'print-pending';
		if (Yii::$app->request->get('member_status') == Member::MEMBER_STATUS_INFORCE) {
			$page = 'print-inforce';
		} else if (Yii::$app->request->get('member_status') == Member::MEMBER_STATUS_DECLINED) {
			$page = 'print-declined';
		}

		return $this->render($page, [
			'batch' => $batch,
			'partner' => $partner,
			'product' => $product,
			'quotation' => $quotation,
			'members' => $members,
			'totalMember' => $totalMember,
			'memberStatus' => $memberStatus,
			'signature' => $signature,
			'qrCodeUrl' => $qrCodeUrl,
		]);
	}

	public function actionPrintSignature($id)
	{
		$this->layout = '/print';

		$memberStatus = Yii::$app->request->get('member_status');

		$batch = Batch::findOne(['id' => $id]);
		$policy = Policy::findOne(['policy_no' => $batch->policy_no]);
		$quotation = Quotation::findOne(['id' => $policy->quotation_id]);
		$partner = Partner::findOne(['id' => $quotation->partner_id]);
		$quotationProduct = QuotationProduct::findOne(['quotation_id' => $policy->quotation_id]);
		$product = Product::findOne(['id' => $quotationProduct->product_id]);

		$members = Member::getAll([
			'policy_no' => $batch->policy_no,
			'batch_no' => $batch->batch_no,
			'member_status' => $memberStatus,
		]);

		$totalMember = Member::countAll([
			'policy_no' => $batch->policy_no,
			'batch_no' => $batch->batch_no,
			'member_status' => $memberStatus,
		]);

		$signature = Signature::findOne(['id' => 1]);

		$page = 'print-pending-signature';
		if (Yii::$app->request->get('member_status') == Member::MEMBER_STATUS_INFORCE) {
			$page = 'print-inforce-signature';
		} else if (Yii::$app->request->get('member_status') == Member::MEMBER_STATUS_DECLINED) {
			$page = 'print-declined-signature';
		}

		return $this->render($page, [
			'batch' => $batch,
			'partner' => $partner,
			'product' => $product,
			'quotation' => $quotation,
			'members' => $members,
			'totalMember' => $totalMember,
			'memberStatus' => $memberStatus,
			'signature' => $signature,
		]);
	}

	
	
	
	
	public function actionExport()
	{
		if (
			Yii::$app->user->isGuest ||
			!User::findIdentityByAccessToken(
				Yii::$app->user->identity->access_token
			)
		) {
			return $this->goHome();
		}


		$params = [
			'status'      => Yii::$app->request->get('status', []),
			'batch_no'    => Yii::$app->request->get('batch_no'),
			'start_date'  => Yii::$app->request->get('start_date'),
			'end_date'    => Yii::$app->request->get('end_date'),
			'id_loan'     => Yii::$app->request->get('id_loan'),
			'nama_kantor' => Yii::$app->request->get('nama_kantor'),
			'approve'     => Yii::$app->request->get('approve'),
			'nama'        => Yii::$app->request->get('nama'),
		];


		$members = BatchByPeserta::getAllProductionParticipant($params);

		if (empty($members)) {
			Yii::$app->session->setFlash(
				'warning',
				'Tidak ada data produksi yang dapat diexport.'
			);

			return $this->redirect(['index', 'status' => $params['status'],
				'batch_no' => $params['batch_no'],
				'start_date' => $params['start_date'],
				'end_date' => $params['end_date'],
				'id_loan' => $params['id_loan'],
				'nama_kantor' => $params['nama_kantor'],
				'approve' => $params['approve'],
				'nama' => $params['nama'],
			]);
		}

		$totalMember = count($members);


		$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();

		$sheet = $spreadsheet->getActiveSheet();

		$sheet->setTitle('Data Produksi');

		$sheet->getPageSetup()
			->setOrientation(
				\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE
			);

		$sheet->getPageSetup()
			->setPaperSize(
				\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_FOLIO
			);


		$sheet->setCellValue('A1', 'LAPORAN DATA PRODUKSI');

		$sheet->mergeCells('A1:O1');

		$sheet->getStyle('A1:O1')->applyFromArray([
			'font' => [
				'bold' => true,
				'size' => 16,
			],
			'alignment' => [
				'horizontal' =>
					\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
				'vertical' =>
					\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
			],
		]);

		$sheet->getRowDimension(1)->setRowHeight(30);

		$sheet->setCellValue('A2', 'Tanggal Export : ' . date('d-m-Y H:i:s'));

		$sheet->mergeCells('A2:O2');



		$header = [
			'NO',
			'PRODUK',
			'BATCH NO',
			'NAMA PESERTA',
			'TANGGAL LAHIR',
			'NOMOR PESERTA',
			'START DATE',
			'END DATE',
			'TERM',
			'PREMI',
			'EXTRA PREMI',
			'NETT PREMI',
			'UANG PERTANGGUNGAN',
			'UW LIMIT',
			'STATUS PESERTA',
			'STATUS DOKUMEN',
			'TANGGAL PENGAJUAN',
			'CABANG',
			'POLICY NO',
		];

		$col = 'A';

		foreach ($header as $value) {
			$sheet->setCellValue($col . '4', $value);
			$col++;
		}


		$sheet->getStyle('A4:O4')->applyFromArray([
			'font' => [
				'bold' => true,
				'color' => [
					'rgb' => 'FFFFFF',
				],
			],
			'fill' => [
				'fillType' =>
					\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
				'startColor' => [
					'rgb' => '1F4E78',
				],
			],
			'alignment' => [
				'horizontal' =>
					\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
				'vertical' =>
					\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
				'wrapText' => true,
			],
			'borders' => [
				'allBorders' => [
					'borderStyle' =>
						\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
				],
			],
		]);

		$sheet->getRowDimension(4)->setRowHeight(30);


		$row = 5;
		$no = 1;

		foreach ($members as $member) {

			$sheet->setCellValue('A' . $row, $no);
			$sheet->setCellValue('B' . $row, isset($member['produk']) ? $member['produk'] : '');
			$sheet->setCellValue('C' . $row, isset($member['batch_no']) ? $member['batch_no'] : '');
			$sheet->setCellValue('D' . $row, isset($member['nama']) ? $member['nama'] : '');
			$sheet->setCellValue('E' . $row, isset($member['tgl_lahir']) ? $member['tgl_lahir'] : '');
			$sheet->setCellValue('F' . $row, isset($member['member_no']) ? $member['member_no'] : '');
			$sheet->setCellValue('G' . $row, isset($member['start_date']) ? $member['start_date'] : '');
			$sheet->setCellValue('H' . $row, isset($member['end_date']) ? $member['end_date'] : '');
			$sheet->setCellValue('I' . $row, isset($member['term']) ? $member['term'] : '');
			$sheet->setCellValue('J' . $row, isset($member['gross_premium']) ? (float) $member['gross_premium'] : 0);
			$sheet->setCellValue('K' . $row, isset($member['extra_premium']) ? (float) $member['extra_premium'] : 0);
			$sheet->setCellValue('L' . $row, isset($member['nett_premium']) ? (float) $member['nett_premium'] : 0);
			$sheet->setCellValue('M' . $row, isset($member['sum_insured']) ? (float) $member['sum_insured'] : 0);
			$sheet->setCellValue('N' . $row, isset($member['medical_code']) ? $member['medical_code'] : '');
			$sheet->setCellValue('O' . $row, isset($member['status']) ? $member['status'] : '');
			$sheet->setCellValue('P' . $row, isset($member['approve']) ? $member['approve'] : '');
			$sheet->setCellValue('Q' . $row, isset($member['created_at']) ? $member['created_at'] : '');
			$sheet->setCellValue('R' . $row, isset($member['nama_kantor']) ? $member['nama_kantor'] : '');
			$sheet->setCellValue('S' . $row, isset($member['policy_no']) ? $member['policy_no'] : '');

			$row++;
			$no++;
		}

		$lastRow = $row - 1;

		if ($lastRow >= 5) {

			$sheet->getStyle('I5:J' . $lastRow)
				->getNumberFormat()
				->setFormatCode('#,##0');

			$sheet->getStyle('A5:O' . $lastRow)->applyFromArray([
				'borders' => [
					'allBorders' => [
						'borderStyle' =>
							\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
					],
				],
				'alignment' => [
					'vertical' =>
						\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
				],
			]);

			$sheet->getStyle('A5:A' . $lastRow)
				->getAlignment()
				->setHorizontal(
					\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER
				);
		}


		foreach (range('A', 'O') as $column) {
			$sheet->getColumnDimension($column)->setAutoSize(true);
		}

		$sheet->getColumnDimension('D')->setWidth(30);
		$sheet->getColumnDimension('N')->setWidth(25);



		$sheet->freezePane('A5');

		$sheet->setAutoFilter('A4:O' . max(4, $lastRow));



		$totalRow = $lastRow + 1;

		$sheet->setCellValue('A' . $totalRow, 'TOTAL DATA');

		$sheet->mergeCells('A' . $totalRow . ':H' . $totalRow);

		$sheet->setCellValue('I' . $totalRow, '=SUM(I5:I' . $lastRow . ')');
		$sheet->setCellValue('J' . $totalRow, '=SUM(J5:J' . $lastRow . ')');

		$sheet->getStyle('A' . $totalRow . ':O' . $totalRow)
			->applyFromArray([
				'font' => [
					'bold' => true,
				],
				'fill' => [
					'fillType' =>
						\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
					'startColor' => [
						'rgb' => 'D9EAF7',
					],
				],
				'borders' => [
					'allBorders' => [
						'borderStyle' =>
							\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
					],
				],
			]);

		$sheet->getStyle('I' . $totalRow . ':J' . $totalRow)
			->getNumberFormat()
			->setFormatCode('#,##0');


		$filename = 'Data-Produksi-' . date('YmdHis') . '.xlsx';

		$tempFile = tempnam(sys_get_temp_dir(), 'export_produksi_');

		if ($tempFile === false) {
			throw new \RuntimeException('Gagal membuat temporary file Excel');
		}

		try {

			$writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter(
				$spreadsheet,
				'Xlsx'
			);

			$writer->save($tempFile);

			Yii::$app->response->sendFile(
				$tempFile,
				$filename,
				[
					'mimeType' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
					'inline' => false,
				]
			)->on(
				\yii\web\Response::EVENT_AFTER_SEND,
				function ($event) use ($tempFile, $spreadsheet) {
					if (file_exists($tempFile)) {
						unlink($tempFile);
					}

					$spreadsheet->disconnectWorksheets();
				}
			);

			return Yii::$app->response;

		} catch (\Exception $e) {

			if (file_exists($tempFile)) {
				unlink($tempFile);
			}

			$spreadsheet->disconnectWorksheets();

			throw $e;
		}
	}

	public function actionExportAccumulation($id)
	{
		if (
			Yii::$app->user->isGuest
			|| !User::findIdentityByAccessToken(Yii::$app->user->identity->access_token)
		) {
			return $this->goHome();
		}

		$member = Member::findOne(['id' => $id]);
		$personal = Personal::findOne(['id' => $member->personal_no]);
		if ($member == null || $personal == null) {
			Yii::$app->session->setFlash('error', "Not found");
			return $this->redirect(['index']);
		}

		$params = [
			'policy_no' => $member->policy_no,
			'name' => $personal->name,
			'birth_date' => $personal->birth_date
		];
		$members = Member::getAll($params);

		$objPHPExcel = new \PHPExcel();
		$objPHPExcel->getActiveSheet()->getPageSetup()->setOrientation(\PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
		$objPHPExcel->getActiveSheet()->getPageSetup()->setPaperSize(\PHPExcel_Worksheet_PageSetup::PAPERSIZE_FOLIO);

		$objPHPExcel->getActiveSheet()->setCellValue('A1', 'NO');
		$objPHPExcel->getActiveSheet()->setCellValue('B1', 'NO POLIS');
		$objPHPExcel->getActiveSheet()->setCellValue('C1', 'NO BATCH');
		$objPHPExcel->getActiveSheet()->setCellValue('D1', 'NO PESERTA');
		$objPHPExcel->getActiveSheet()->setCellValue('E1', 'NAMA PESERTA');
		$objPHPExcel->getActiveSheet()->setCellValue('F1', 'TGL LAHIR');
		$objPHPExcel->getActiveSheet()->setCellValue('G1', 'USIA');
		$objPHPExcel->getActiveSheet()->setCellValue('H1', 'TGL MULAI');
		$objPHPExcel->getActiveSheet()->setCellValue('I1', 'TGL AKHIR');
		$objPHPExcel->getActiveSheet()->setCellValue('J1', 'UP AS POKOK');
		$objPHPExcel->getActiveSheet()->setCellValue('K1', 'PREMI');
		$objPHPExcel->getActiveSheet()->setCellValue('L1', 'EM');
		$objPHPExcel->getActiveSheet()->setCellValue('M1', 'TOTAL PREMI');

		$baseRow = 2;
		$i = 1;
		foreach ($members as $member) {
			$objPHPExcel->getActiveSheet()->setCellValue('A' . $baseRow, $i);
			$objPHPExcel->getActiveSheet()->setCellValue('B' . $baseRow, $member['policy_no']);
			$objPHPExcel->getActiveSheet()->setCellValue('C' . $baseRow, $member['batch_no']);
			$objPHPExcel->getActiveSheet()->setCellValue('D' . $baseRow, $member['member_no']);
			$objPHPExcel->getActiveSheet()->setCellValue('E' . $baseRow, $member['name']);
			$objPHPExcel->getActiveSheet()->setCellValue('F' . $baseRow, $member['birth_date']);
			$objPHPExcel->getActiveSheet()->setCellValue('G' . $baseRow, $member['age']);
			$objPHPExcel->getActiveSheet()->setCellValue('H' . $baseRow, $member['start_date']);
			$objPHPExcel->getActiveSheet()->setCellValue('I' . $baseRow, $member['end_date']);
			$objPHPExcel->getActiveSheet()->setCellValue('J' . $baseRow, $member['sum_insured']);
			$objPHPExcel->getActiveSheet()->setCellValue('K' . $baseRow, $member['gross_premium']);
			$objPHPExcel->getActiveSheet()->setCellValue('L' . $baseRow, $member['em_premium']);
			$objPHPExcel->getActiveSheet()->setCellValue('M' . $baseRow, $member['nett_premium']);

			$baseRow++;
			$i++;
		}

		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="member-accumulation.xlsx"');
		header('Cache-Control: max-age=0');
		$objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, "Excel2007");
		$objWriter->save('php://output');
		exit;
	}

	/**
	 * Displays a single Member model.
	 * @param int $id ID
	 * @return string
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionView($id)
	{
		$batch = Member::findOne(['id' => $id]);

		if ($batch === null) {
			throw new \yii\web\NotFoundHttpException('Member tidak ditemukan.');
		}

		$policy = Policy::findOne([
			'policy_no' => $batch->policy_no
		]);

		$quotationProduct = QuotationProduct::findOne([
			'quotation_id' => $policy->quotation_id
		]);

		$product = Product::findOne([
			'id' => $quotationProduct->product_id
		]);

		$partner = Partner::findOne([
			'id' => $policy->partner_id
		]);

		$personals = $this->findPersonal(
			$batch->policy_no,
			$batch->batch_no
		);

		// ID MEMBER yang dipilih dari Search
		$memberId = Yii::$app->request->get('member_id');
		
		$model = Member::findOne(['policy_no' => $batch->policy_no, 'batch_no' => $batch->batch_no]);
		$filecbc = [];
		
		// var_dump($model);
		
		if ($model !== null && $model->id_pengajuan != null) {
			$filecbc = map_member_dokumen_medis::find()
        ->asArray()
        ->where([
            'id_loan' => $model->id_pengajuan,
            'jenis_dokumen' => 'pengajuan',
        ])
        ->all();
		}
		

		$params = [
			'policy_no'  => $batch->policy_no,
			'batch_no'   => $batch->batch_no,
			'member_id'  => $memberId,

			'birth_date'     => Yii::$app->request->get('birth_date'),
			'start_date'     => Yii::$app->request->get('start_date'),
			'end_date'       => Yii::$app->request->get('end_date'),
			'status'         => Yii::$app->request->get('status'),
			'member_status'  => Yii::$app->request->get('member_status'),
			'reas_status'    => Yii::$app->request->get('reas_status'),
			'is_accumulated' => Yii::$app->request->get('is_accumulated'),
			'total_show'     => Yii::$app->request->get(
				'total_show',
				Member::PAGE_SIZE
			),
		];

		$totalMember = BatchByPeserta::countAllDataproduksi($params);

		$pagination = new Pagination([
			'totalCount' => $totalMember,
			'pageSize' => $params['total_show'],
			'pageSizeParam' => false,
		]);

		$params['offset'] = $pagination->offset;
		$params['limit'] = $pagination->limit;
		$params['sort'] = SORT_ASC;

		$members = BatchByPeserta::getAllProductionParticipant($params);

		return $this->render('view', [
			'batch' => $batch,
			'product' => $product,
			'members' => $members,
			'partner' => $partner,
			'personals' => $personals,
			'pagination' => $pagination,
			'filecbc' => $filecbc,
		]);
	}

	public function actionAccumulation($id)
	{
		$this->layout = 'clean';

		$member = Member::findOne(['id' => $id]);
		$personal = Personal::findOne(['personal_no' => $member->personal_no]);
		if ($member == null || $personal == null) {
			Yii::$app->session->setFlash('error', "Not found");
			return $this->redirect(['index']);	
		}

		$params = [
			'policy_no' => $member->policy_no,
			'name' => $personal->name,
			'birth_date' => $personal->birth_date
		];
		$members = Member::getAccumulation($params);

		return $this->render('accumulation', [
			'member' => $member,
			'personal' => $personal,
			'members' => $members,
		]);
	}

	/**
	 * Creates a new Member model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 * @return string|\yii\web\Response
	 */
	public function actionCreate()
	{
		if (
			Yii::$app->user->isGuest
			|| !User::findIdentityByAccessToken(Yii::$app->user->identity->access_token)
		) {
			return $this->goHome();
		}

		return $this->render('create');
	}

	public function actionUpload()
	{
		if (
			Yii::$app->user->isGuest
			|| !User::findIdentityByAccessToken(Yii::$app->user->identity->access_token)
		) {
			return $this->goHome();
		}

		$policyNo = Yii::$app->request->post('policy_no');
		$file = UploadedFile::getInstanceByName('file');

		$policy = Policy::findOne(['policy_no' => $policyNo]);
		if ($policy == null) {
			Yii::$app->session->setFlash('error', "Policy not found");
			return $this->redirect(['create']);
		}

		$quotation = Quotation::findOne(['id' => $policy->quotation_id]);
		if ($quotation == null) {
			Yii::$app->session->setFlash('error', "Quotation not found");
			return $this->redirect(['create']);
		}

		$quotationCommission = QuotationCommission::findOne(['quotation_id' => $policy->quotation_id]);
		if ($quotationCommission == null) {
			Yii::$app->session->setFlash('error', "Quotation Commission not found");
			return $this->redirect(['create']);
		}

		$quotationProduct = QuotationProduct::findOne(['quotation_id' => $policy->quotation_id]);
		if ($quotationProduct == null) {
			Yii::$app->session->setFlash('error', "Quotation Product not found");
			return $this->redirect(['create']);
		}

		$currentDate = new \DateTime();
		$createdAt = $currentDate->format('Y-m-d H:i:s');
		$createdBy = Yii::$app->user->identity->id;

		$batch = Batch::find()->where(['policy_no' => $policyNo])->orderBy(['id' => SORT_DESC])->one();
		if ($batch != null) {
			$batchNo = (int)$batch->batch_no + 1;
		} else {
			$batchNo = 1;
		}

		$inputFileType = \PHPExcel_IOFactory::identify($file->tempName);
		$objReader = \PHPExcel_IOFactory::createReader($inputFileType);
		$objPHPExcel = $objReader->load($file->tempName);
		$sheetData = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);

		$baseRow = 2;
		$members = [];
		$totalMember = 0;
		$totalUp = 0;
		$totalGrossPremium = 0;
		$totalDiscountPremium = 0;
		$totalExtraPremium = 0;
		$totalSavingPremium = 0;
		$totalNettPremium = 0;
		while (!empty($sheetData[$baseRow]['D'])) {
			$birthDate = Utils::trueBirthDate($sheetData[$baseRow]['F']);
			$sumInsured = Utils::removeComma($sheetData[$baseRow]['L']);
			$personal = new Personal();
			$personal->name = $sheetData[$baseRow]['D'];
			$personal->birth_date = $birthDate;
			$personal->personal_no = Personal::generatePersonalNo($personal->name, $personal->birth_date);
			$personal->gender = $sheetData[$baseRow]['H'];
			$personal->id_card_no = $sheetData[$baseRow]['Q'];
			$personal->phone = $sheetData[$baseRow]['S'];
			$personal->email = $sheetData[$baseRow]['R'];
			$personal->address = $sheetData[$baseRow]['T'];
			$personal->province = $sheetData[$baseRow]['V'];
			$personal->city = $sheetData[$baseRow]['U'];
			if ($personal->save(false)) {
				$startDate = Utils::convertDateToYmd($sheetData[$baseRow]['J']);
				$endDate = Utils::convertDateToYmd($sheetData[$baseRow]['K']);

				$age = Member::getAge($quotation->age_calculate, $birthDate, $startDate);
				$term = Member::getTerm($quotation->rate_type, $startDate, $endDate);

				if ($quotation->rate_type == RateType::RATE_ROUND_UP) {
					$termYear = ceil($term / 12);
				} else {
					$termYear = floor($term / 12);
				}

				if ($quotationProduct->rate_type == ProductRateType::AGE_TERM) {
					$quotationRate = QuotationRate::findOne([
						'quotation_id' => $policy->quotation_id,
						'age' => $age,
						'term' => ($quotationProduct->period_type == PeriodType::ANNUALLY) ? $termYear : $term
					]);
				} else {
					$quotationRate = QuotationRate::findOne([
						'quotation_id' => $policy->quotation_id,
						'term' => ($quotationProduct->period_type == PeriodType::ANNUALLY) ? $termYear : $term
					]);
				}

				$quotationTc = QuotationTc::findOne([
					'quotation_id' => $policy->quotation_id,
				]);
				
				// update by edo 11-08-2023//	 
				$cekAcumulate = (new \yii\db\Query())
					->select('sum(sum_insured) as Total')
					->from('Member')
					->where(['member_status' => 'Inforce','personal_no' =>$personal->personal_no])
					->andWhere(['not', [Member::tableName() . '.member_no' => null]])
					->one();	 
				
				var_dump($cekAcumulate);	
				
				if($cekAcumulate != 0)
				{
					$sub_total_Acumulate = ((int)$cekAcumulate['Total'] + (int)$sumInsured);
					
					$quotationUwLimit = QuotationUwLimit::find()
					->where(['quotation_id' => $policy->quotation_id])
					->andWhere(['<=', 'min_age', $age])
					->andWhere(['>=', 'max_age', $age])
					->andWhere(['<=', 'min_si', $sub_total_Acumulate])
					->andWhere(['>=', 'max_si', $sub_total_Acumulate])
					->one();
					
					var_dump ($sub_total_Acumulate);
				}
				
				else
				{
				$quotationUwLimit = QuotationUwLimit::find()
					->where(['quotation_id' => $policy->quotation_id])
					->andWhere(['<=', 'min_age', $age])
					->andWhere(['>=', 'max_age', $age])
					->andWhere(['<=', 'min_si', $sumInsured])
					->andWhere(['>=', 'max_si', $sumInsured])
					->one();
				}	
				
				// batas update//
				
				$stncDate = Member::getStnc($startDate, $quotationTc->retroactive);
				$totalPremium = $sumInsured * $quotationRate->rate / 1000;
				$grossPremium = $totalPremium;
				$basicPremium = $totalPremium;
				$discount = $totalPremium * $quotationCommission->discount / 100;
				$nettPremium = $totalPremium - $discount;

				$status = Member::MEMBER_STATUS_PENDING;
				if ($quotationUwLimit->medical_code == 'GOA' || $quotationUwLimit->medical_code == 'FC') {
					$status = Member::MEMBER_STATUS_INFORCE;
				}

				$statusReason = '';
				$accStatus = '';

				$otherMember = Personal::find()
					->asArray()
					->select([
						Personal::tableName() . '.id'
					])
					->innerJoin(Member::tableName(), Member::tableName() . '.personal_no = ' . Personal::tableName() . '.personal_no')
					->where([
						Member::tableName() . '.policy_no' => $policyNo,
						Personal::tableName() . '.name' => $personal->name,
						Personal::tableName() . '.birth_date' => $personal->birth_date
					])
					->andWhere(['not', [Member::tableName() . '.member_no' => null]])
					->one();
					
				
				// update by edo 11-08-2023//
				
				$rows = (new \yii\db\Query())
				->select(['personal_no'])
				->from('Member')
				->where(['member_status' => 'Inforce','personal_no' =>$personal->personal_no])
				->andWhere(['not', [Member::tableName() . '.member_no' => null]])
				->all();
				
				// var_dump($rows);
				
				// if ($othermember != null) {
					// $accstatus .= "accumulated";
				// }
				
				if ($rows != null) {
					$accStatus .= "Accumulated";
				}
				
				// batas update//

				if ($age < $quotationTc->min_age || $age > $quotationTc->max_age) {
					$statusReason .= "Age does not meet the requirements\n";
				}
				if ($termYear > $quotationTc->max_term) {
					$statusReason .= "Term does not meet the requirements\n";
				}
				if ($sumInsured > $quotationTc->max_si) {
					$statusReason .= "SI does not meet the requirements\n";
				}
				if ($totalPremium < $quotationTc->min_premi) {
					$statusReason .= "Premi does not meet the requirements\n";
				}
				if ($quotationUwLimit->medical_code == '') {
					$statusReason .= "Medical does not meet the requirements\n";
				}
				if ($statusReason != '' || $quotationUwLimit->medical_code != 'GOA' ) {
					$status = Member::MEMBER_STATUS_PENDING;
				}

				$members[] = [
					'member_no' => $sheetData[$baseRow]['E'],
					'policy_no' => $policyNo,
					'batch_no' => str_pad($batchNo, 6, '0', STR_PAD_LEFT),
					'personal_no' => $personal->personal_no,
					'branch' => $sheetData[$baseRow]['B'],
					'age' => $age,
					'branch_code' => $sheetData[$baseRow]['P'],
					'account_no' => $sheetData[$baseRow]['N'],
					'bank_branch' => $sheetData[$baseRow]['O'],
					'term' => $term,
					'start_date' => Utils::convertDateToYmd($sheetData[$baseRow]['J']),
					'end_date' => Utils::convertDateToYmd($sheetData[$baseRow]['K']),
					'sum_insured' => $sumInsured,
					'total_si' => $sumInsured,
					'rate_premi' => $quotationRate->rate,
					'total_premium' => $totalPremium,
					'gross_premium' => $grossPremium,
					'basic_premium' => $basicPremium,
					'nett_premium' => $nettPremium,
					'percentage_discount' => $quotationCommission->discount,
					'discount_premium' => $discount,
					'medical_code' => $quotationUwLimit->medical_code,
					'member_status' => $status,
					'status_reason' => $statusReason,
					'stnc_date' => $stncDate,
					'acc_status' => $accStatus,
					'created_at' => $createdAt,
					'created_by' => $createdBy,
				];

				$totalUp += $sumInsured;
				$totalGrossPremium += $grossPremium;
				$totalDiscountPremium += $discount;
				$totalExtraPremium += 0;
				$totalSavingPremium += 0;
				$totalNettPremium += $nettPremium;
				$totalMember++;
			}

			$baseRow++;
		}

		if (count($members) == 0) {
			Yii::$app->session->setFlash('error', "Member was empty");
			return $this->redirect(['create']);
		}

		$batch = new Batch();
		$batch->batch_no = str_pad($batchNo, 6, '0', STR_PAD_LEFT);
		$batch->policy_no = $policyNo;
		$batch->total_member = $totalMember;
		$batch->total_member_accepted = 0;
		$batch->total_member_pending = $totalMember;
		$batch->total_up = $totalUp;
		$batch->total_gross_premium = $totalGrossPremium;
		$batch->total_discount_premium = $totalDiscountPremium;
		$batch->total_extra_premium = $totalExtraPremium;
		$batch->total_saving_premium = $totalSavingPremium;
		$batch->total_nett_premium = $totalNettPremium;
		$batch->status = Batch::STATUS_OPEN;
		$batch->created_at = $createdAt;
		$batch->created_by = $createdBy;
		if (!$batch->save(false)) {
			Yii::$app->session->setFlash('error', "Error while saving Batch");
			return $this->redirect(['create']);
		}

		$attributes = [
			'member_no',
			'policy_no',
			'batch_no',
			'personal_no',
			'branch',
			'age',
			'branch_code',
			'account_no',
			'bank_branch',
			'term',
			'start_date',
			'end_date',
			'sum_insured',
			'total_si',
			'rate_premi',
			'total_premium',
			'gross_premium',
			'basic_premium',
			'nett_premium',
			'percentage_discount',
			'discount_premium',
			'medical_code',
			'member_status',
			'status_reason',
			'stnc_date',
			'acc_status',
			'created_at',
			'created_by'
		];
		$modelSave = Yii::$app->db->createCommand()
			->batchInsert(Member::tableName(), $attributes, $members)
			->execute();
		if (!$modelSave) {
			Yii::$app->session->setFlash('error', "Error while saving Member");
			return $this->redirect(['create']);
		}

		// yii::$app->session->setflash('success', "successfully uploaded");
		 // return $this->redirect([
			 // 'view',
			// 'id' => $batch->id
		 // ]);
	}

	public function actionUploadExisting()
	{
		if (
			Yii::$app->user->isGuest
			|| !User::findIdentityByAccessToken(Yii::$app->user->identity->access_token)
		) {
			return $this->goHome();
		}

		$batchId = Yii::$app->request->post('batch_id');
		$file = UploadedFile::getInstanceByName('file');

		$currentDate = new \DateTime();
		$createdAt = $currentDate->format('Y-m-d H:i:s');
		$createdBy = Yii::$app->user->identity->id;

		$batch = Batch::findOne(['id' => $batchId]);
		if ($batch == null) {
			Yii::$app->session->setFlash('error', "Not found");
			return $this->redirect(['index']);
		}

		$policy = Policy::findOne(['policy_no' => $batch->policy_no]);
		if ($policy == null) {
			Yii::$app->session->setFlash('error', "Policy not found");
			return $this->redirect(['create']);
		}

		$quotation = Quotation::findOne(['id' => $policy->quotation_id]);
		if ($quotation == null) {
			Yii::$app->session->setFlash('error', "Quotation not found");
			return $this->redirect(['create']);
		}

		$quotationProduct = QuotationProduct::findOne(['quotation_id' => $policy->quotation_id]);
		if ($quotationProduct == null) {
			Yii::$app->session->setFlash('error', "Quotation Product not found");
			return $this->redirect(['create']);
		}

		$quotationCommission = QuotationCommission::findOne(['quotation_id' => $policy->quotation_id]);
		if ($quotationCommission == null) {
			Yii::$app->session->setFlash('error', "Quotation Commission not found");
			return $this->redirect(['create']);
		}

		$inputFileType = \PHPExcel_IOFactory::identify($file->tempName);
		$objReader = \PHPExcel_IOFactory::createReader($inputFileType);
		$objPHPExcel = $objReader->load($file->tempName);
		$sheetData = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);

		$baseRow = 2;
		$members = [];
		$totalMember = 0;
		$totalUp = 0;
		$totalGrossPremium = 0;
		$totalDiscountPremium = 0;
		$totalExtraPremium = 0;
		$totalSavingPremium = 0;
		$totalNettPremium = 0;
		while (!empty($sheetData[$baseRow]['D'])) {
			$birthDate = Utils::trueBirthDate($sheetData[$baseRow]['F']);
			$sumInsured = Utils::removeComma($sheetData[$baseRow]['L']);
			$personal = new Personal();
			$personal->name = $sheetData[$baseRow]['D'];
			$personal->birth_date = $birthDate;
			$personal->personal_no = Personal::generatePersonalNo($personal->name, $personal->birth_date);
			$personal->gender = $sheetData[$baseRow]['H'];
			$personal->id_card_no = $sheetData[$baseRow]['Q'];
			$personal->phone = $sheetData[$baseRow]['S'];
			$personal->email = $sheetData[$baseRow]['R'];
			$personal->address = $sheetData[$baseRow]['T'];
			$personal->province = $sheetData[$baseRow]['V'];
			$personal->city = $sheetData[$baseRow]['U'];
			if ($personal->save(false)) {
				$startDate = Utils::convertDateToYmd($sheetData[$baseRow]['J']);
				$endDate = Utils::convertDateToYmd($sheetData[$baseRow]['K']);

				$age = Member::getAge($quotation->age_calculate, $birthDate, $startDate);
				$term = Member::getTerm($quotation->rate_type, $startDate, $endDate);

				if ($quotation->rate_type == RateType::RATE_ROUND_UP) {
					$termYear = ceil($term / 12);
				} else {
					$termYear = floor($term / 12);
				}

				if ($quotationProduct->rate_type == ProductRateType::AGE_TERM) {
					if ($quotationProduct->period_type == PeriodType::ANNUALLY) {
						$quotationRate = QuotationRate::findOne([
							'quotation_id' => $policy->quotation_id,
							'age' => $age,
							'term' => $termYear
						]);
					} else {
						$quotationRate = QuotationRate::findOne([
							'quotation_id' => $policy->quotation_id,
							'age' => $age,
							'term' => $term
						]);
					}
				} else {
					$quotationRate = QuotationRate::findOne([
						'quotation_id' => $policy->quotation_id,
						'term' => $termYear
					]);
				}

				$quotationTc = QuotationTc::findOne([
					'quotation_id' => $policy->quotation_id,
				]);

				$quotationUwLimit = QuotationUwLimit::find()
					->where(['quotation_id' => $policy->quotation_id])
					->andWhere(['<=', 'min_age', $age])
					->andWhere(['>=', 'max_age', $age])
					->andWhere(['<=', 'min_si', $sumInsured])
					->andWhere(['>=', 'max_si', $sumInsured])
					->one();

				$stncDate = Member::getStnc($startDate, $quotationTc->retroactive);
				$totalPremium = $sumInsured * $quotationRate->rate / 1000;
				$grossPremium = $totalPremium;
				$basicPremium = $totalPremium;
				$discount = $totalPremium * $quotationCommission->discount / 100;
				$nettPremium = $totalPremium - $discount;

				$status = Member::MEMBER_STATUS_PENDING;
				if ($quotationUwLimit->medical_code == 'GOA' || $quotationUwLimit->medical_code == 'FC') {
					$status = Member::MEMBER_STATUS_INFORCE;
				}

				$statusReason = '';
				$accStatus = '';

				$otherMember = Personal::find()
					->asArray()
					->select([
						Personal::tableName() . '.id'
					])
					->innerJoin(Member::tableName(), Member::tableName() . '.personal_no = ' . Personal::tableName() . '.personal_no')
					->where([
						Member::tableName() . '.policy_no' => $batch->policy_no,
						Personal::tableName() . '.name' => $personal->name,
						Personal::tableName() . '.birth_date' => $personal->birth_date
					])
					->andWhere(['not', [Member::tableName() . '.member_no' => null]])
					->one();
				if ($otherMember != null) {
					$accStatus .= "Accumulated";
				}

				if ($age < $quotationTc->min_age || $age > $quotationTc->max_age) {
					$statusReason .= "Age does not meet the requirements\n";
				}
				if ($termYear > $quotationTc->max_term) {
					$statusReason .= "Term does not meet the requirements\n";
				}
				if ($sumInsured > $quotationTc->max_si) {
					$statusReason .= "SI does not meet the requirements\n";
				}
				if ($totalPremium < $quotationTc->min_premi) {
					$statusReason .= "Premi does not meet the requirements\n";
				}
				if ($quotationUwLimit->medical_code == '') {
					$statusReason .= "Medical does not meet the requirements\n";
				}
				if ($accStatus != '' || $statusReason != '') {
					$status = Member::MEMBER_STATUS_PENDING;
				}

				$members[] = [
					'member_no' => $sheetData[$baseRow]['E'],
					'policy_no' => $batch->policy_no,
					'batch_no' => $batch->batch_no,
					'personal_no' => $personal->personal_no,
					'branch' => $sheetData[$baseRow]['B'],
					'age' => $age,
					'branch_code' => $sheetData[$baseRow]['P'],
					'account_no' => $sheetData[$baseRow]['N'],
					'bank_branch' => $sheetData[$baseRow]['O'],
					'term' => $term,
					'start_date' => Utils::convertDateToYmd($sheetData[$baseRow]['J']),
					'end_date' => Utils::convertDateToYmd($sheetData[$baseRow]['K']),
					'sum_insured' => $sumInsured,
					'total_si' => $sumInsured,
					'rate_premi' => $quotationRate->rate,
					'total_premium' => $totalPremium,
					'gross_premium' => $grossPremium,
					'basic_premium' => $basicPremium,
					'nett_premium' => $nettPremium,
					'percentage_discount' => $quotationCommission->discount,
					'discount_premium' => $discount,
					'medical_code' => $quotationUwLimit->medical_code,
					'member_status' => $status,
					'status_reason' => $statusReason,
					'stnc_date' => $stncDate,
					'acc_status' => $accStatus,
					'created_at' => $createdAt,
					'created_by' => $createdBy,
				];

				$totalUp += $sumInsured;
				$totalGrossPremium += $grossPremium;
				$totalDiscountPremium += $discount;
				$totalExtraPremium += 0;
				$totalSavingPremium += 0;
				$totalNettPremium += $nettPremium;
				$totalMember++;
			}

			$baseRow++;
		}

		if (count($members) == 0) {
			Yii::$app->session->setFlash('error', "Member was empty");
			return $this->redirect(['create']);
		}

		$batch->batch_no = $batch->batch_no;
		$batch->policy_no = $batch->policy_no;
		$batch->total_member = $totalMember;
		$batch->total_member_accepted = 0;
		$batch->total_member_pending = $totalMember;
		$batch->total_up = $totalUp;
		$batch->total_gross_premium = $totalGrossPremium;
		$batch->total_discount_premium = $totalDiscountPremium;
		$batch->total_extra_premium = $totalExtraPremium;
		$batch->total_saving_premium = $totalSavingPremium;
		$batch->total_nett_premium = $totalNettPremium;
		$batch->status = Batch::STATUS_OPEN;
		$batch->created_at = $createdAt;
		$batch->created_by = $createdBy;
		if (!$batch->save(false)) {
			Yii::$app->session->setFlash('error', "Error while saving Batch");
			return $this->redirect(['create']);
		}

		$attributes = [
			'member_no',
			'policy_no',
			'batch_no',
			'personal_no',
			'branch',
			'age',
			'branch_code',
			'account_no',
			'bank_branch',
			'term',
			'start_date',
			'end_date',
			'sum_insured',
			'total_si',
			'rate_premi',
			'total_premium',
			'gross_premium',
			'basic_premium',
			'nett_premium',
			'percentage_discount',
			'discount_premium',
			'medical_code',
			'member_status',
			'status_reason',
			'stnc_date',
			'acc_status',
			'created_at',
			'created_by'
		];
		$modelSave = Yii::$app->db->createCommand()
			->batchInsert(Member::tableName(), $attributes, $members)
			->execute();
		if (!$modelSave) {
			Yii::$app->session->setFlash('error', "Error while saving Member");
			return $this->redirect(['create']);
		}

		Yii::$app->session->setFlash('success', "Successfully uploaded");
		return $this->redirect([
			'view',
			'id' => $batchId,
		]);
	}

	/**
	 * Updates an existing Member model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param int $id ID
	 * @return string|\yii\web\Response
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionUpdate()
	{
		if (
			Yii::$app->user->isGuest
			|| !User::findIdentityByAccessToken(Yii::$app->user->identity->access_token)
		) {
			return $this->goHome();
		}

		$batch = Batch::findOne(['id' => Yii::$app->request->post('batch_id')]);
		if ($batch == null) {
			Yii::$app->session->setFlash('error', "Batch not found");
			return $this->redirect([
				'view',
				'id' => Yii::$app->request->post('batch_id'),
			]);
		}

		$policy = Policy::findOne(['policy_no' => Yii::$app->request->post('policy_no')]);
		if ($policy == null) {
			Yii::$app->session->setFlash('error', "Policy not found");
			return $this->redirect([
				'view',
				'id' => Yii::$app->request->post('batch_id'),
			]);
		}

		$member = Member::updateAll(['policy_no' => $policy->policy_no], [
			'batch_no' => $batch->batch_no,
			'policy_no' => $batch->policy_no
		]);
		if (!$member) {
			Yii::$app->session->setFlash('error', "Error while saving Member");
			return $this->redirect([
				'view',
				'id' => Yii::$app->request->post('batch_id'),
			]);
		}

		$batch->policy_no = $policy->policy_no;
		if (!$batch->save(false)) {
			Yii::$app->session->setFlash('error', "Error while saving Batch");
			return $this->redirect([
				'view',
				'id' => Yii::$app->request->post('batch_id'),
			]);
		}

		Yii::$app->session->setFlash('success', "Policy No Successfully saved");
		return $this->redirect([
			'view',
			'id' => Yii::$app->request->post('batch_id'),
		]);
	}

	public function actionUpdateMember()
	{
		if (
			Yii::$app->user->isGuest
			|| !User::findIdentityByAccessToken(Yii::$app->user->identity->access_token)
		) {
			return $this->goHome();
		}

		$model = Member::findOne(['id' => Yii::$app->request->post('id')]);
		if ($model == null) {
			Yii::$app->session->setFlash('error', "Member not found");
			return $this->redirect([
				'view',
				'id' => Yii::$app->request->post('batch_id'),
			]);
		}
		$extra_premi = Yii::$app->request->post('extra_premium'); 
		$nett_premium = $model->gross_premium + $extra_premi;	
		$dateTime = new \DateTime();
		$currentDateTime = $dateTime->format('Y-m-d H:i:s');

		
		$model->updated_at = $currentDateTime;
		$model->updated_by = Yii::$app->user->identity->id;
		$model->extra_premium = Yii::$app->request->post('extra_premium');
		$model->nett_premium = $nett_premium ;
		if (!$model->save(false)) {
			Yii::$app->session->setFlash('error', "Error while saving");
			return $this->redirect([
				'view',
				'id' => Yii::$app->request->post('id'),
			]);
		}

		Yii::$app->session->setFlash('success', "Member Successfully saved");
		return $this->redirect([
			'view',
			'id' => $model->id
		]);
	
	}

	public function actionApprove($id)
	{
		if (
			Yii::$app->user->isGuest
			|| !User::findIdentityByAccessToken(Yii::$app->user->identity->access_token)
		) {
			return $this->goHome();
		}
		


		$batch = Member::findOne(['id' => $id]);
		if ($batch == null) {
			Yii::$app->session->setFlash('error', "Member not found");
			return $this->redirect(['index']);
		}
		
	
		
		$members = Member::find()
			->where([
				'batch_no' => $batch->batch_no,
				'policy_no' => $batch->policy_no
				
			])
			->all();
			
	
		$existingMemberTotal = Member::find()
			->where([
				'and',
				['policy_no' => $batch->policy_no],
				['!=', 'member_no', '']
			])
			->count();
			$runningNo = $existingMemberTotal + 1;
		
		foreach ($members as $member) {

			$member->member_no = Member::generateMemberNo($runningNo, $batch->policy_no);
			$member->status = Member::STATUS_INFORCE;
			$member->member_status = Member::MEMBER_STATUS_INFORCE;
			$member->save(false);
			
			$runningNo++;
			
			$sertifikat = $this->generateSertifikat($member);
		}
		

		Yii::$app->session->setFlash('success', "Successfully Approved");
		// return $this->redirect(['view', 'id' => $id]);
		
		 return $this->redirect(['index']);
	}

	/**
	 * Deletes an existing Member model.
	 * If deletion is successful, the browser will be redirected to the 'index' page.
	 * @param int $id ID
	 * @return \yii\web\Response
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionDelete($id)
	{
		if (
			Yii::$app->user->isGuest
			|| !User::findIdentityByAccessToken(Yii::$app->user->identity->access_token)
		) {
			return $this->goHome();
		}

		$batch = Batch::findOne(['id' => $id]);
		if ($batch == null) {
			Yii::$app->session->setFlash('error', "Batch not found");
			return $this->redirect(['view', 'id' => $id]);
		}

		$batch->delete();
		Member::deleteAll([
			'policy_no' => $batch->policy_no,
			'batch_no' => $batch->batch_no,
		]);

		Yii::$app->session->setFlash('success', "Successfully deleted");
		return $this->redirect(['index']);
	}

	public function actionDeleteMember($id)
	{
		if (
			Yii::$app->user->isGuest
			|| !User::findIdentityByAccessToken(Yii::$app->user->identity->access_token)
		) {
			return $this->goHome();
		}

		$member = Member::findOne(['id' => $id]);
		$batchId = $member->id;
		$member->delete();

		Yii::$app->session->setFlash('success', "Successfully deleted");
		return $this->redirect([
			'view',
			'id' => $batchId,
		]);
	}

	/**
	 * Finds the Member model based on its primary key value.
	 * If the model is not found, a 404 HTTP exception will be thrown.
	 * @param int $id ID
	 * @return Member the loaded model
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	protected function findModel($id)
	{
		if (($model = Member::findOne(['id' => $id])) !== null) {
			return $model;
		}

		throw new NotFoundHttpException('The requested page does not exist.');
	}

	protected function findPersonal($policyNo, $batchNo)
	{
		return Member::find()
			->select([
				Member::tableName() . '.id',
				'CONCAT(`' . Personal::tableName() . '`.`name` , \' - \' , `' . Personal::tableName() . '`.`birth_date`) AS name',
			])
			->asArray()
			->innerJoin(Personal::tableName(), Personal::tableName() . '.personal_no = ' . Member::tableName() . '.personal_no')
			->where([
				Member::tableName() . '.policy_no' => $policyNo,
				Member::tableName() . '.batch_no' => $batchNo,
			])
			->all();
	}
	
	
	public function actionApprovedoc($id_loan)
	{
		Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

		try {

			// ==========================================
			// STEP 1 - CHECK REQUEST
			// ==========================================
			if (!Yii::$app->request->isPost) {
				return [
					'Result' => [
						'message' => 'Request harus POST',
						'kode_response' => '01',
						'status' => '405',
					],
				];
			}

			$action = Yii::$app->request->post('action');
			$keterangan = Yii::$app->request->post('keterangan');
			$keterangan = trim($keterangan);

			// $document = map_member_dokumen_medis::find()
				// ->where([
					// 'id_loan' => $id_loan,
					// 'jenis_dokumen' => 'pengajuan',
				// ])
				// ->one();
				
			$document = map_member_dokumen_medis::find()
			->where([
				'id_loan' => $id_loan,
				'jenis_dokumen' => 'pengajuan',
			])
			->orderBy(['id' => SORT_DESC])
			->one();

			if (!$document) {
				return [
					'Result' => [
						'message' => 'Document tidak ditemukan',
						'kode_response' => '02',
						'status' => '404',
					],
				];
			}
			
			if (empty($keterangan)) { return [ 'Result' => [ 'message' => 'Keterangan wajib diisi', 'kode_response' => '04', 'status' => '400', ], ]; }

			// ==========================================
			// STEP 3 - UPDATE STATUS
			// ==========================================
			if ($action === 'approve') 
			{ 
			$document->approve = 'DISETUJUI'; 
			}
			 elseif ($action === 'DITOLAK')
			 {
			 $document->approve = 'DITOLAK'; 
			}
			 elseif ($action === 'diproses') 
			{ 
			$document->approve = 'DIPROSES'; 
			}
			 elseif ($action === 'menunggu') 
			{ 
			$document->approve = 'Menunggu kelengkapan dokumen'; 
			}
			
			
			$document->keterangan = $keterangan;
			if (!$document->save(false)) {
				return [
					'Result' => [
						'message' => 'Gagal menyimpan status dokumen',
						'kode_response' => '03',
						'status' => '500',
					],
				];
			}

			$model = member::findOne([
				'id_loan' => $id_loan,
			]);


			$loginResponse = $model->callAPIPostMemberLoginRiau();

			// DEBUG LOGIN
			if (empty($loginResponse['token'])) {

				return [
					'Result' => [
						'message' => 'Token Bank tidak didapat',
						'kode_response' => '04',
						'status' => '401',
					],

					'debug' => [
						'login_response' => $loginResponse,
					],
				];
			}

			$token = $loginResponse['token'];

			$apiResponse = $model->callAPIPostConfirmationDocumentRiau(
				$token,
				$model,
				$document
			);
			
			echo '<pre>';
			print_r($apiResponse);
			echo '</pre>';
			exit;

			if (
				isset($apiResponse['response']['Result'])
			) {

				return [
					'Result' => [
						'message' =>
							$apiResponse['response']['Result']['message']
							?? 'Response Bank',

						'kode_response' =>
							$apiResponse['response']['Result']['kode_response']
							?? '00',

						'status' =>
							$apiResponse['response']['Result']['status']
							?? '500',
					],

					'debug' => [
						'payload' => $apiResponse['payload'] ?? null,
						'http_code' => $apiResponse['http_code'] ?? null,
						'body' => $apiResponse['body'] ?? null,
					],
				];
			}
	
			return [
				'Result' => [
					'message' => 'Bank tidak memberikan response Result',
					'kode_response' => '07',
					'status' => '500',
				],

				'debug' => [
					'api_response' => $apiResponse,
				],
			];

		} catch (\Throwable $e) {

			Yii::error(
				'Approvedoc Error: ' .
				$e->getMessage() .
				"\n" .
				$e->getTraceAsString(),
				'api'
			);

			return [
				'Result' => [
					'message' => $e->getMessage(),
					'kode_response' => '99',
					'status' => '500',
				],
			];
		}
	}
	
	
	
	
	
	public function actionDownloadDokumen()
	{
		$request = Yii::$app->request;

		// Request harus POST.
		if (!$request->isPost) {
			throw new \yii\web\BadRequestHttpException(
				'Request harus menggunakan POST.'
			);
		}

		// Ambil NIK dan tanggal dari form.
		$noKtp = trim(
			(string) $request->post('no_ktp', '')
		);

		$tglBuka = trim(
			(string) $request->post('tgl_buka', '')
		);

		// Validasi NIK harus 16 digit.
		if (!preg_match('/^[0-9]{16}$/D', $noKtp)) {
			Yii::error([
				'error' => 'NIK tidak valid',
				'panjang_nik' => strlen($noKtp),
			], 'cbc-sftp');

			throw new \yii\web\BadRequestHttpException(
				'Nomor KTP harus terdiri dari 16 digit angka.'
			);
		}

		// Validasi format tanggal dd-mm-yyyy.
		if (!preg_match('/^[0-9]{2}-[0-9]{2}-[0-9]{4}$/D', $tglBuka)) {
			Yii::error([
				'error' => 'Format tanggal tidak valid',
				'tanggal' => $tglBuka,
			], 'cbc-sftp');

			throw new \yii\web\BadRequestHttpException(
				'Tanggal dokumen harus berformat dd-mm-yyyy.'
			);
		}

		// Validasi tanggal kalender.
		$tanggal = \DateTime::createFromFormat(
			'!d-m-Y',
			$tglBuka
		);

		$dateErrors = \DateTime::getLastErrors();

		if (
			$tanggal === false ||
			(
				$dateErrors !== false &&
				(
					$dateErrors['warning_count'] > 0 ||
					$dateErrors['error_count'] > 0
				)
			) ||
			$tanggal->format('d-m-Y') !== $tglBuka
		) {
			throw new \yii\web\BadRequestHttpException(
				'Tanggal dokumen tidak valid.'
			);
		}

		$tanggalFile = $tanggal->format('dmy');

		$filePrefix = $noKtp . '_' .
					  $tanggalFile . '_001_2';

		Yii::info([
			'tanggal_buka' => $tglBuka,
			'tanggal_file' => $tanggalFile,
			'file_prefix' => $filePrefix,
		], 'cbc-sftp');

		// Download file dari SFTP Bank.
		$result = $this->downloadFileFromBankSftp(
				$filePrefix
			);

			$document = map_member_dokumen_medis::find()
				->where([
					'ktp' => $noKtp,
					'jenis_dokumen' => 'pengajuan',
				])
				->orderBy(['id' => SORT_DESC])
				->one();

			// Simpan nama file ZIP jika download berhasil.
			if (
				is_array($result) &&
				!empty($result['success']) &&
				$document !== null
			) 
			{
				// Ambil nama file lengkap beserta ekstensi .zip.
				$fileName = basename(
					$result['file_name'] ?? ''
				);

				if ($fileName !== '') {
					$document->files = $fileName;

					if (!$document->save(false)) {
						Yii::error([
							'message' => 'Gagal update field files.',
							'id' => $document->id,
							'files' => $document->files,
						], 'cbc-sftp');
					}
				}
			}

		// Jika file gagal ditemukan atau diunduh.
		if (
			!is_array($result) ||
			empty($result['success'])
		) {
			$message = is_array($result)
				? (
					$result['message'] ??
					'Dokumen CBC tidak ditemukan di SFTP Bank.'
				)
				: 'Respons download dari SFTP tidak valid.';

			Yii::error([
				'file_prefix' => $filePrefix,
				'message' => $message,
			], 'cbc-sftp');

			Yii::$app->session->setFlash(
				'error',
				$message
			);

			return $this->redirect(
				$request->referrer ?: ['index']
			);
		}

		// Ambil lokasi file hasil download.
		$localPath = $result['local_path'] ?? '';
		$fileName = $result['file_name'] ?? '';

		// Pastikan file tersedia dan dapat dibaca.
		if (
			empty($localPath) ||
			empty($fileName) ||
			!is_file($localPath) ||
			!is_readable($localPath)
		) {
			Yii::error([
				'file_prefix' => $filePrefix,
				'message' => 'File lokal tidak tersedia atau tidak terbaca.',
			], 'cbc-sftp');

			Yii::$app->session->setFlash(
				'error',
				'File CBC ditemukan, tetapi tidak dapat dibaca.'
			);

			return $this->redirect(
				$request->referrer ?: ['index']
			);
		}

		// Kirim file ZIP ke komputer pengguna.
		return Yii::$app->response->sendFile(
			$localPath,
			basename($fileName),
			[
				'mimeType' => 'application/zip',
				'inline' => false,
			]
		);
	}

	private function downloadFileFromBankSftp($filePrefix)
	{
		// Production
		$host = '10.119.1.22';
		$port = 22;
		$username = 'reliance';
		$password = 'Rel!@nc3FTpBRK$';

		$remoteDir = '/RLC/outgoing/';

		$localDir = Yii::getAlias('@runtime/cbc');

		if (!is_dir($localDir)) {
			if (!mkdir($localDir, 0777, true)) {
				return [
					'success' => false,
					'message' => 'Gagal membuat folder penyimpanan dokumen CBC'
				];
			}
		}

		try {
			if (!function_exists('ssh2_connect')) {
				return [
					'success' => false,
					'message' => 'Extension PHP SSH2 tidak tersedia'
				];
			}

			$connection = \ssh2_connect($host, $port);

			if (!$connection) {
				return [
					'success' => false,
					'message' => 'Gagal koneksi ke SFTP Bank'
				];
			}

			if (!\ssh2_auth_password(
				$connection,
				$username,
				$password
			)) {
				return [
					'success' => false,
					'message' => 'Gagal authentication SFTP Bank'
				];
			}

			$sftp = \ssh2_sftp($connection);

			if (!$sftp) {
				return [
					'success' => false,
					'message' => 'Gagal membuat koneksi SFTP'
				];
			}

			// Buka direktori SFTP.
			$remoteDirUrl = 'ssh2.sftp://' .
				intval($sftp) .
				$remoteDir;

			$handle = opendir($remoteDirUrl);

			if ($handle === false) {
				return [
					'success' => false,
					'message' => 'Gagal membaca direktori SFTP: ' . $remoteDir
				];
			}

			$matches = [];

			// Cari file berdasarkan prefix tanpa sequence.
			while (($file = readdir($handle)) !== false) {
				if (preg_match(
					'/^' . preg_quote($filePrefix, '/') . '_\d+\.zip$/i',
					$file
				)) {
					$matches[] = $file;
				}
			}

			closedir($handle);

			if (empty($matches)) {
				return [
					'success' => false,
					'message' => 'File tidak ditemukan dengan prefix: ' .
						$filePrefix
				];
			}

			// Urutkan berdasarkan sequence terbesar.
			usort($matches, function ($a, $b) {
				preg_match('/_(\d+)\.zip$/i', $a, $ma);
				preg_match('/_(\d+)\.zip$/i', $b, $mb);

				return (int) $mb[1] <=> (int) $ma[1];
			});

			// Ambil file dengan sequence terbesar.
			$fileName = $matches[0];

			$remotePath = $remoteDir . $fileName;

			$remoteFile = 'ssh2.sftp://' .
				intval($sftp) .
				$remotePath;

			$localPath = $localDir .
				DIRECTORY_SEPARATOR .
				$fileName;

			// Periksa file remote.
			if (!file_exists($remoteFile)) {
				return [
					'success' => false,
					'message' => 'File tidak tersedia: ' . $remotePath
				];
			}

			// Baca file dari SFTP.
			$content = file_get_contents($remoteFile);

			if ($content === false) {
				return [
					'success' => false,
					'message' => 'Gagal membaca file dari SFTP Bank'
				];
			}

			// Simpan hasil download ke server aplikasi.
			$saved = file_put_contents($localPath, $content);

			if ($saved === false) {
				return [
					'success' => false,
					'message' => 'Gagal menyimpan file CBC ke lokal'
				];
			}

			Yii::info(
				'File CBC berhasil didownload: ' .
				$remotePath . ' -> ' . $localPath,
				'cbc-sftp'
			);

			return [
				'success' => true,
				'file_name' => $fileName,
				'remote_path' => $remotePath,
				'local_path' => $localPath,
				'size' => $saved,
				'matches' => $matches
			];

		} catch (\Throwable $e) {
			Yii::error(
				'SFTP CBC Error: ' . $e->getMessage(),
				'cbc-sftp'
			);

			return [
				'success' => false,
				'message' => $e->getMessage()
			];
		}
	}
	
	
	public function actionDownloadCertifikat()
	{
		$request = Yii::$app->request;

		// Request harus POST.
		if (!$request->isPost) {
			throw new \yii\web\BadRequestHttpException(
				'Request harus menggunakan POST.'
			);
		}

		$nomorRekening = trim(
			(string) $request->post('nomor_rekening', '')
		);

		$noAkad = trim(
			(string) $request->post('nomor_akad', '')
		);

		// Hilangkan titik dari nomor akad.
		$noAkad = str_replace('.', '', $noAkad);

		// Validasi parameter.
		if ($nomorRekening === '' || $noAkad === '') {
			throw new \yii\web\BadRequestHttpException(
				'Nomor rekening dan nomor akad wajib diisi.'
			);
		}

		// Prefix tanpa sequence.
		$filePrefix = $nomorRekening . '_' .
					  $noAkad . '_005_2';

		Yii::info([
			'nomor_rekening' => $nomorRekening,
			'nomor_akad' => $noAkad,
			'file_prefix' => $filePrefix,
		], 'cbc-sftp');

		// Download file dari SFTP Bank.
		$result = $this->downloadFileCertifikat($filePrefix);

		// Periksa hasil download.
		if (
			!is_array($result) ||
			empty($result['success'])
		) {
			$message = is_array($result)
				? ($result['message'] ?? 'Download sertifikat gagal.')
				: 'Download sertifikat gagal.';

			Yii::error(
				'Download sertifikat gagal: ' . $message,
				'cbc-sftp'
			);

			throw new \yii\web\NotFoundHttpException($message);
		}

		$localPath = $result['local_path'];
		$fileName = $result['file_name'];

		// Pastikan file lokal tersedia.
		if (!is_file($localPath) || !is_readable($localPath)) {
			throw new \yii\web\NotFoundHttpException(
				'File sertifikat tidak tersedia di server aplikasi.'
			);
		}

		// Kirim ZIP ke browser.
		return Yii::$app->response->sendFile(
			$localPath,
			basename($fileName),
			[
				'mimeType' => 'application/zip',
				'inline' => false,
			]
		);
	}

	
	
	private function downloadFileCertifikat($filePrefix)
	{
		// Konfigurasi SFTP production.
		$host = '10.119.1.22';
		$port = 22;
		$username = 'reliance';
		$password ='Rel!@nc3FTpBRK$';

		$remoteDir = '/RLC/incoming/';

		$localDir = Yii::getAlias('@runtime/cbc');

		// Pastikan password tersedia.
		if ($password === false || $password === '') {
			return [
				'success' => false,
				'message' => 'Konfigurasi password SFTP belum tersedia.',
			];
		}

		// Buat folder lokal jika belum tersedia.
		if (!is_dir($localDir)) {
			if (!mkdir($localDir, 0775, true) && !is_dir($localDir)) {
				return [
					'success' => false,
					'message' => 'Gagal membuat folder penyimpanan sertifikat.',
				];
			}
		}

		try {
			// Periksa extension SSH2.
			if (!function_exists('ssh2_connect')) {
				return [
					'success' => false,
					'message' => 'Extension PHP SSH2 tidak tersedia.',
				];
			}

			// Koneksi SSH.
			$connection = @ssh2_connect($host, $port);

			if (!$connection) {
				return [
					'success' => false,
					'message' => 'Gagal koneksi ke SFTP Bank.',
				];
			}

			// Authentication.
			if (!@ssh2_auth_password(
				$connection,
				$username,
				$password
			)) {
				return [
					'success' => false,
					'message' => 'Authentication SFTP Bank gagal.',
				];
			}

			// Membuat koneksi SFTP.
			$sftp = @ssh2_sftp($connection);

			if (!$sftp) {
				return [
					'success' => false,
					'message' => 'Gagal membuat koneksi SFTP.',
				];
			}

			// URL direktori remote.
			$remoteDirUrl = 'ssh2.sftp://' .
				intval($sftp) .
				$remoteDir;

			$handle = @opendir($remoteDirUrl);

			if ($handle === false) {
				return [
					'success' => false,
					'message' => 'Gagal membaca direktori SFTP: ' .
						$remoteDir,
				];
			}

			$matches = [];

			while (($file = readdir($handle)) !== false) {


				$pattern = '/^' .
					preg_quote($filePrefix, '/') .
					'(?:_(\d+))?\.zip$/i';

				if (preg_match($pattern, $file, $match)) {
					$matches[] = [
						'name' => $file,
						'sequence' => isset($match[1]) && $match[1] !== ''
							? (int) $match[1]
							: 0,
					];
				}
			}

			closedir($handle);

			if (empty($matches)) {
				return [
					'success' => false,
					'message' => 'File sertifikat tidak ditemukan dengan prefix: ' .
						$filePrefix,
				];
			}

			// Urutkan berdasarkan sequence terbesar.
			usort($matches, function ($a, $b) {
				return $b['sequence'] <=> $a['sequence'];
			});

			// Ambil nama file yang ditemukan.
			$fileName = $matches[0]['name'];

			$remotePath = $remoteDir . $fileName;

			$remoteFile = 'ssh2.sftp://' .
				intval($sftp) .
				$remotePath;

			$localPath = $localDir .
				DIRECTORY_SEPARATOR .
				basename($fileName);

			// Baca file ZIP dari SFTP.
			$remoteStream = @fopen($remoteFile, 'rb');

			if ($remoteStream === false) {
				return [
					'success' => false,
					'message' => 'Gagal membuka file remote: ' .
						$remotePath,
				];
			}

			// Simpan file ke server aplikasi.
			$localStream = @fopen($localPath, 'wb');

			if ($localStream === false) {
				fclose($remoteStream);

				return [
					'success' => false,
					'message' => 'Gagal membuat file lokal: ' .
						$localPath,
				];
			}

			$copied = stream_copy_to_stream(
				$remoteStream,
				$localStream
			);

			fclose($remoteStream);
			fclose($localStream);

			if ($copied === false) {
				@unlink($localPath);

				return [
					'success' => false,
					'message' => 'Gagal menyalin file ZIP dari SFTP.',
				];
			}

			// Validasi ukuran file.
			if ($copied <= 0) {
				@unlink($localPath);

				return [
					'success' => false,
					'message' => 'File ZIP kosong atau tidak berhasil diunduh.',
				];
			}

			Yii::info([
				'message' => 'File sertifikat berhasil diunduh.',
				'remote_path' => $remotePath,
				'local_path' => $localPath,
				'size' => $copied,
				'matches' => $matches,
			], 'cbc-sftp');

			return [
				'success' => true,
				'file_name' => $fileName,
				'remote_path' => $remotePath,
				'local_path' => $localPath,
				'size' => $copied,
				'matches' => $matches,
			];

		} catch (\Throwable $e) {
			Yii::error(
				'SFTP Sertifikat Error: ' . $e->getMessage(),
				'cbc-sftp'
			);

			return [
				'success' => false,
				'message' => 'Terjadi kesalahan SFTP: ' .
					$e->getMessage(),
			];
		}
	}
	
	private function generateSertifikat($members)
	{

		$folder  = Yii::getAlias('@runtime/cbc');

		if (!is_dir($folder)) {
			throw new \RuntimeException(
				'Folder temporary tidak ditemukan: ' . $folder
			);
		}

		if (!is_writable($folder)) {
			throw new \RuntimeException(
				'Folder temporary tidak writable: ' . $folder
			);
		}

		$id_pengajuan   = $members->id_pengajuan;
	

		$fileName =
			$id_pengajuan . '.pdf';

		$pdfFileName = $fileName;

		$pdfPath =
			$folder .
			DIRECTORY_SEPARATOR .
			$pdfFileName;

		

		$pdf = new \FPDF('L', 'mm', 'A4');

		$pdf->SetMargins(0, 0, 0);
		$pdf->SetAutoPageBreak(false);

		$pdf->AddPage();

		$pdf->SetFillColor(255, 255, 255);

		$pdf->Rect(
			0,
			0,
			297,
			210,
			'F'
		);


		$pdf->SetFillColor(42, 46, 111);

		$pdf->Rect(
			0,
			0,
			297,
			25,
			'F'
		);

		$pdf->SetFillColor(235, 52, 35);

		$pdf->Rect(
			0,
			25,
			297,
			2,
			'F'
		);



		$logoReliance =
			Yii::getAlias(
				'@webroot/uploads/assets/reliance.png'
			);

		if (file_exists($logoReliance)) {

			$pdf->Image(
				$logoReliance,
				7,
				4,
				55,
				17
			);

		} else {

			$pdf->SetTextColor(255, 255, 255);

			$pdf->SetFont(
				'Arial',
				'B',
				20
			);

			$pdf->SetXY(
				7,
				4
			);

			$pdf->Cell(
				55,
				8,
				'Reliance',
				0,
				1
			);

			$pdf->SetFont(
				'Arial',
				'',
				8
			);

			$pdf->SetXY(
				8,
				14
			);

			$pdf->Cell(
				55,
				5,
				'Life Unit Syariah',
				0,
				1
			);
		}


		$logoSyariah =
			Yii::getAlias(
				'@webroot/uploads/assets/syariah.png'
			);

		if (file_exists($logoSyariah)) {

			$pdf->Image(
				$logoSyariah,
				255,
				3,
				34,
				19
			);
		}


		$watermark =
			Yii::getAlias(
				'@webroot/uploads/assets/watermark.png'
			);

		if (file_exists($watermark)) {

			$pdf->Image(
				$watermark,
				105,
				48,
				90,
				90
			);
		}

		$pdf->SetTextColor(0, 0, 0);

		$pdf->SetFont(
			'Arial',
			'',
			10
		);

		$pdf->SetXY(
			0,
			32
		);

		$pdf->Cell(
			297,
			5,
			'Bismillahirrahmanirrahim',
			0,
			1,
			'C'
		);


		$pdf->SetFont(
			'Arial',
			'B',
			11
		);

		$pdf->Cell(
			297,
			6,
			'SERTIFIKAT KEPESERTAAN ASURANSI JIWA SYARIAH',
			0,
			1,
			'C'
		);


		$pdf->SetFont(
			'Arial',
			'B',
			9
		);

		$pdf->Cell(
			297,
			5,
			'No Polis: ' . $members->policy_no,
			0,
			1,
			'C'
		);


		$pdf->SetFont(
			'Arial',
			'',
			9
		);

		$y = 55;


		// Nama
		$pdf->SetXY(33, $y);

		$pdf->Cell(
			35,
			5,
			'Nama',
			0
		);

		$pdf->Cell(
			5,
			5,
			':',
			0
		);

		$pdf->Cell(
			100,
			5,
			strtoupper($members->nama),
			0
		);


		// Nomor Sertifikat
		$y += 6;

		$pdf->SetXY(33, $y);

		$pdf->Cell(
			35,
			5,
			'Nomor Sertifikat',
			0
		);

		$pdf->Cell(
			5,
			5,
			':',
			0
		);

		$nomorSertifikat =
			!empty($members->member_no)
				? $members->member_no
				: $members->member_no;

		$pdf->Cell(
			100,
			5,
			$nomorSertifikat,
			0
		);


		// Tanggal lahir
		$y += 6;

		$pdf->SetXY(33, $y);

		$pdf->Cell(
			35,
			5,
			'Tanggal Lahir',
			0
		);

		$pdf->Cell(
			5,
			5,
			':',
			0
		);

		$tanggalLahir = '-';

		if (!empty($members->tgl_lahir)) {

			$tanggalLahir =
				date(
					'd-M-y',
					strtotime($members->tgl_lahir)
				);
		}

		$pdf->Cell(
			100,
			5,
			$tanggalLahir,
			0
		);


		$y += 13;

		$pdf->SetXY(
			33,
			$y
		);

		$pdf->Cell(
			0,
			5,
			'Adalah Peserta dari Pemegang Polis Asuransi Jiwa Syariah:',
			0,
			1
		);


		$pemegangPolis =
			'PT Jamkrida Jabar (Perseroda)';



		$y += 7;

		$pdf->SetFont(
			'Arial',
			'B',
			9
		);

		$pdf->SetXY(
			25,
			$y
		);

		$pdf->Cell(
			247,
			5,
			strtoupper($pemegangPolis),
			0,
			1,
			'C'
		);

		$pdf->SetFont(
			'Arial',
			'',
			9
		);

		$y += 12;

		$pdf->SetXY(
			33,
			$y
		);

		$pdf->Cell(
			0,
			5,
			'Dengan ketentuan Asuransi sebagai berikut:',
			0,
			1
		);


		$detailY = $y + 8;


		// Produk
		$pdf->SetXY(
			33,
			$detailY
		);

		$pdf->Cell(
			38,
			5,
			'Produk Asuransi',
			0
		);

		$pdf->Cell(
			5,
			5,
			':',
			0
		);

		$produk =
			'Reliance Pembiayaan Syariah';

		$pdf->Cell(
			95,
			5,
			$produk,
			0
		);


		// Manfaat
		$detailY += 6;

		$pdf->SetXY(
			33,
			$detailY
		);

		$pdf->Cell(
			38,
			5,
			'Manfaat Asuransi',
			0
		);

		$pdf->Cell(
			5,
			5,
			':',
			0
		);

		$pdf->Cell(
			95,
			5,
			'Menurun',
			0
		);


		// Masa Asuransi
		$detailY += 6;

		$pdf->SetXY(
			33,
			$detailY
		);

		$pdf->Cell(
			38,
			5,
			'Masa Asuransi',
			0
		);

		$pdf->Cell(
			5,
			5,
			':',
			0
		);

		$term =
			!empty($members->term)
				? $members->term . ' Bulan'
				: '-';

		$pdf->Cell(
			95,
			5,
			$term,
			0
		);


		// Periode
		$detailY += 6;

		$pdf->SetXY(
			33,
			$detailY
		);

		$pdf->Cell(
			38,
			5,
			'Periode Asuransi',
			0
		);

		$pdf->Cell(
			5,
			5,
			':',
			0
		);

		$periode = '-';

		if (
			!empty($members->start_date) &&
			!empty($members->end_date)
		) {

			$periode =
				date(
					'd-M-y',
					strtotime($members->start_date)
				)
				.
				' s/d '
				.
				date(
					'd-M-y',
					strtotime($members->end_date)
				);
		}

		$pdf->Cell(
			95,
			5,
			$periode,
			0
		);


		// Uang Asuransi
		$detailY += 6;

		$pdf->SetXY(
			33,
			$detailY
		);

		$pdf->Cell(
			38,
			5,
			'Uang Asuransi',
			0
		);

		$pdf->Cell(
			5,
			5,
			':',
			0
		);

		$sumInsured =
			!empty($members->sum_insured)
				? number_format(
					$members->sum_insured,
					0,
					',',
					'.'
				)
				: '0';

		$pdf->Cell(
			95,
			5,
			$sumInsured,
			0
		);

		$rightY = $y + 8;


		// Gross
		$pdf->SetXY(
			160,
			$rightY
		);

		$pdf->Cell(
			38,
			5,
			'Kontribusi Gross',
			0
		);

		$pdf->Cell(
			5,
			5,
			':',
			0
		);

		$grossPremium =
			!empty($members->gross_premium)
				? number_format(
					$members->gross_premium,
					0,
					',',
					'.'
				)
				: '0';

		$pdf->Cell(
			50,
			5,
			$grossPremium,
			0
		);


		// Extra
		
		$rightY += 6;

		$pdf->SetXY(
			160,
			$rightY
		);

		$pdf->Cell(
			38,
			5,
			'Extra Kontribusi',
			0
		);

		$pdf->Cell(
			5,
			5,
			':',
			0
		);
		
		$extra_premium =
			!empty($members->extra_premium)
				? number_format(
					$members->extra_premium,
					0,
					',',
					'.'
				)
				: '0';

		$pdf->Cell(
			50,
			5,
			$extra_premium,
			0
		);


		// Total
		$rightY += 6;

		$pdf->SetXY(
			160,
			$rightY
		);

		$pdf->SetFont(
			'Arial',
			'B',
			9
		);

		$totalPremium =
			!empty($members->total_premium)
				? $members->total_premium
				: $totalPremium;

		$totalPremium =
			number_format(
				$totalPremium,
				0,
				',',
				'.'
			);

		$pdf->Cell(
			38,
			5,
			'Total Kontribusi',
			0
		);

		$pdf->Cell(
			5,
			5,
			':',
			0
		);

		$pdf->Cell(
			50,
			5,
			$totalPremium,
			0
		);


		$pdf->SetFont(
			'Arial',
			'',
			5.5
		);

		$pdf->SetXY(
			33,
			174
		);

		$catatan =
			'Sertifikat ini tunduk pada Ketentuan Polis Asuransi serta ketentuan lain yang '
			. 'tercantum di dalam atau melekat pada Polis dan merupakan bagian yang tidak '
			. 'terpisahkan dari Perjanjian Asuransi.';

		$pdf->MultiCell(
			102,
			3,
			$catatan,
			1,
			'L'
		);


		$pdf->SetFont(
			'Arial',
			'I',
			5.5
		);

		$pdf->SetXY(
			33,
			190
		);

		$pdf->Cell(
			150,
			4,
			'*Sertifikat Asuransi ini berlaku apabila pembayaran sudah dilakukan dan efektif masuk ke dalam rekening PT Asuransi Jiwa Reliance Indonesia Unit Syariah',
			0
		);


		$tanggalBuka =
			date('d-M-y');

		if (!empty($totalPremium->start_date)) {

			$tanggalBuka =
				date(
					'd-M-y',
					strtotime($totalPremium->start_date)
				);
		}


		$pdf->SetFont(
			'Arial',
			'',
			8
		);

		$pdf->SetXY(
			205,
			145
		);

		$pdf->Cell(
			70,
			5,
			'Jakarta, ' . $tanggalBuka,
			0,
			1,
			'C'
		);


		$pdf->SetFont(
			'Arial',
			'B',
			8
		);

		$pdf->SetX(
			205
		);

		$pdf->Cell(
			70,
			5,
			'PT Asuransi Jiwa Reliance Indonesia Unit Syariah',
			0,
			1,
			'C'
		);


		$signature =
			Yii::getAlias(
				'@webroot/uploads/assets/signature.png'
			);

		if (file_exists($signature)) {

			$pdf->Image(
				$signature,
				228,
				155,
				28,
				20
			);
		}


		$pdf->SetFont(
			'Arial',
			'B',
			8
		);

		$pdf->SetXY(
			205,
			178
		);

		$pdf->Cell(
			70,
			5,
			'Gideon Heru Prasetya',
			0,
			1,
			'C'
		);


		$pdf->SetFont(
			'Arial',
			'',
			8
		);

		$pdf->SetXY(
			205,
			183
		);

		$pdf->Cell(
			70,
			5,
			'Direktur Utama',
			0,
			1,
			'C'
		);


		$pdf->SetDrawColor(
			180,
			180,
			180
		);

		$pdf->Line(
			6,
			198,
			291,
			198
		);


		$pdf->SetFont(
			'Arial',
			'B',
			7
		);

		$pdf->SetXY(
			6,
			200
		);

		$pdf->Cell(
			70,
			4,
			'PT Asuransi Jiwa Reliance Indonesia',
			0,
			1
		);


		$pdf->SetFont(
			'Arial',
			'',
			6.5
		);

		$pdf->SetXY(
			6,
			204
		);

		$pdf->Cell(
			70,
			3,
			'Gedung Soho West Point, Kota Kedoya',
			0,
			1
		);

		$pdf->SetXY(
			6,
			207
		);

		$pdf->Cell(
			70,
			3,
			'Jl. Macan, Kav. 4-5, Kedoya Utara, Kebon Jeruk',
			0,
			1
		);


		$pdf->SetXY(
			78,
			202
		);

		$pdf->Cell(
			55,
			4,
			'Tel. +62 21 2119 9444 (Hotline)',
			0,
			1
		);


		$pdf->SetXY(
			136,
			202
		);

		$pdf->Cell(
			55,
			4,
			'https://reliance-life.co.id',
			0,
			1
		);


		$pdf->SetXY(
			136,
			206
		);

		$pdf->Cell(
			55,
			4,
			'info@reliance-life.co.id',
			0,
			1
		);


		$pdf->SetXY(
			194,
			204
		);

		$pdf->Cell(
			45,
			4,
			'Member of Reliance Group',
			0,
			1
		);


		$pdf->SetFont(
			'Arial',
			'B',
			7
		);

		$pdf->SetXY(
			250,
			204
		);

		$pdf->Cell(
			40,
			4,
			'your reliable partner',
			0,
			1,
			'R'
		);


		$pdf->Output(
			'F',
			$pdfPath
		);


		if (!file_exists($pdfPath)) {

			throw new \Exception(
				'PDF sertifikat gagal dibuat: ' . $pdfPath
			);
		}

		$autoload =
			Yii::getAlias(
				'@webroot/protected/sftp-lib/vendor/autoload.php'
			);

		if (!file_exists($autoload)) {

			throw new \Exception(
				'Autoload phpseclib tidak ditemukan: ' .
				$autoload
			);
		}

		require_once $autoload;


		if (
			!class_exists(
				'\phpseclib3\Net\SFTP'
			)
		) {

			throw new \Exception(
				'Class phpseclib3\\Net\\SFTP tidak tersedia'
			);
		}


		return [

			

			'sftp' => [

				'success' =>
					true,

				
			]
		];
	}
	
	public function actionApproveMassal()
	{
		Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

		// 1. VALIDASI LOGIN
		if (
			Yii::$app->user->isGuest
			|| !User::findIdentityByAccessToken(
				Yii::$app->user->identity->access_token
			)
		) {
			return [
				'success' => false,
				'message' => 'Session login tidak valid. Silakan login kembali.'
			];
		}

		// 2. AMBIL ID PESERTA YANG DIPILIH
		$ids = Yii::$app->request->post('ids', []);

		if (!is_array($ids) || empty($ids)) {
			return [
				'success' => false,
				'message' => 'Silakan pilih minimal satu peserta.'
			];
		}

		$ids = array_values(array_unique(array_filter(
			array_map('intval', $ids),
			function ($id) {
				return $id > 0;
			}
		)));

		if (empty($ids)) {
			return [
				'success' => false,
				'message' => 'ID peserta tidak valid.'
			];
		}

		// 3. CARI MEMBER YANG DIPILIH
		$selectedMembers = Member::find()
			->where(['id' => $ids])
			->all();

		if (empty($selectedMembers)) {
			return [
				'success' => false,
				'message' => 'Data peserta tidak ditemukan.'
			];
		}

		// 4. KELOMPOKKAN BERDASARKAN BATCH DAN POLICY
		// Satu batch hanya diproses satu kali.
		$batches = [];

		foreach ($selectedMembers as $member) {

			$key = serialize([
				$member->batch_no,
				$member->policy_no
			]);

			$batches[$key] = [
				'batch_no' => $member->batch_no,
				'policy_no' => $member->policy_no
			];
		}

		$transaction = Yii::$app->db->beginTransaction();

		$totalApproved = 0;

		try {

			// 5. PROSES APPROVAL SETIAP BATCH
			foreach ($batches as $batchData) {

				$batch = Member::find()
					->where([
						'batch_no' => $batchData['batch_no'],
						'policy_no' => $batchData['policy_no']
					])
					->one();

				if ($batch === null) {
					continue;
				}

				// Ambil seluruh peserta dalam batch dan policy yang sama
				$members = Member::find()
					->where([
						'batch_no' => $batch->batch_no,
						'policy_no' => $batch->policy_no
					])
					->all();

				// Nomor member terakhir
				$existingMemberTotal = Member::find()
					->where([
						'and',
						['policy_no' => $batch->policy_no],
						['!=', 'member_no', '']
					])
					->count();

				$runningNo = $existingMemberTotal + 1;

				// 6. UPDATE SELURUH MEMBER
				foreach ($members as $member) {

					$member->member_no = Member::generateMemberNo(
						$runningNo,
						$batch->policy_no
					);

					$member->status = Member::STATUS_INFORCE;

					$member->member_status = Member::MEMBER_STATUS_INFORCE;

					if (!$member->save(false)) {
						throw new \Exception(
							'Gagal menyimpan member ID: ' . $member->id
						);
					}

					$runningNo++;

					// Generate sertifikat seperti actionApprove sebelumnya
					$this->generateSertifikat($member);

					$totalApproved++;
				}
			}

			$transaction->commit();

			return [
				'success' => true,
				'message' => 'Successfully Approved ' .
					$totalApproved . ' peserta dari ' .
					count($batches) . ' batch.',
				'total_approved' => $totalApproved,
				'total_batch' => count($batches)
			];

		} catch (\Throwable $e) {

			$transaction->rollBack();

			Yii::error(
				'Approve Massal Error: ' . $e->getMessage(),
				__METHOD__
			);

			return [
				'success' => false,
				'message' => 'Approve massal gagal. ' . $e->getMessage()
			];
		}
	}


}
