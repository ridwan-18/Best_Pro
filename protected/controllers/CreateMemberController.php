<?php

namespace app\controllers;

use Yii;
use app\models\CreateMember;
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
use app\models\Dokumen_Medis;
use app\models\map_member_dokumen_medis;
use yii\web\Response;
use FPDF;
use app\models\BatchByPeserta;
/**
 * MemberController implements the CRUD actions for Member model.
 */
class CreateMemberController extends Controller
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
			'status' => Yii::$app->request->get('status'),
			'batch_no' => Yii::$app->request->get('batch_no'),
			'start_date' => Yii::$app->request->get('start_date'),
			'end_date' => Yii::$app->request->get('end_date'),
			'id_loan' => Yii::$app->request->get('id_loan'),
			'username' => Yii::$app->request->get('username'),
			'member_name' => Yii::$app->request->get('member_name'),
		];

		$totalModel = BatchByPeserta::countAllDataproduksi(
			$paramsGetAllProduksi
		);

		$pagination = new Pagination([
			'totalCount' => $totalModel,
			'pageSize' => BatchByPeserta::PAGE_SIZE,
			'pageSizeParam' => false,
		]);

		$paramsGetAllProduksi = array_merge(
			$paramsGetAllProduksi,
			[
				'offset' => $pagination->offset,
				'limit' => $pagination->limit,
				'sort' => SORT_DESC,
			]
		);

		$models = BatchByPeserta::getAllProductionParticipant(
			$paramsGetAllProduksi
		);

		// Ambil seluruh data batch sesuai hak akses user
		$batchList = Batch::getAll();

		// Buat mapping berdasarkan policy_no dan batch_no
		$batchFiles = [];

		foreach ($batchList as $item) {
			$key = $item['policy_no'] . '|' . $item['batch_no'];

			$batchFiles[$key] = $item['files'];
		}

		return $this->render('index', [
			'models' => $models,
			'pagination' => $pagination,
			'batchFiles' => $batchFiles,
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
		$idLoan = Yii::$app->request->get('id');
		// $memberStatus = Yii::$app->request->get('member_status');
		
		$member = Member::findOne(['id' => $id]);
		$personal_no= $member->personal_no;
		
		$personal = personal::findOne(['personal_no' => $personal_no]);
		// var_dump($personal);
		
		$batch = Batch::findOne(['id' => $id]);
		$policy = Policy::findOne(['policy_no' => $batch->policy_no]);
		$quotation = Quotation::findOne(['id' => $policy->quotation_id]);
		$partner = Partner::findOne(['id' => $quotation->partner_id]);
		$quotationProduct = QuotationProduct::findOne(['quotation_id' => $policy->quotation_id]);
		$product = Product::findOne(['id' => $quotationProduct->product_id]);

		$members = Member::getAll([
			'policy_no' => $batch->policy_no,
			'batch_no' => $batch->batch_no,
			// 'member_status' => $memberStatus,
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

		// $page = 'print-pending';
		$page = 'print';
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
			'member' => $member,
			'personal' => $personal,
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

	public function actionPrintTest()
	{
		$this->layout = '/print';

		$idLoan = Yii::$app->request->get('id_loan');
		
		$batch = Batch::findOne(['id' => $id]);
		$policy = Policy::findOne(['policy_no' => $batch->policy_no]);
		$quotation = Quotation::findOne(['id' => $policy->quotation_id]);
		$partner = Partner::findOne(['id' => $quotation->partner_id]);
		$quotationProduct = QuotationProduct::findOne(['quotation_id' => $policy->quotation_id]);
		$product = Product::findOne(['id' => $quotationProduct->product_id]);

		$member = Member::findOne(['id_loan' => $idLoan]);
		$personal = personal :: findOne(['personal_no' => $member->personal_no]);

		$signature = Signature::findOne(['id' => 1]);

		$qrCodeFilename = 'policy-' . $id . '.png';
		$qrCode = (new QrCode(Url::base(true) . '/member/print-signature/?id=' . $id . '&member_status=' . $memberStatus))
			->setSize(75)
			->setMargin(5);
		$qrCode->writeFile(\Yii::getAlias('@webroot') . '/uploads/signature/' . $qrCodeFilename);
		$qrCodeUrl = Url::base() . Signature::PICTURE_PATH . $qrCodeFilename;

		return $this->render('print-test', [
			'member' => $member,
			'signature' => $signature,
			'qrCodeUrl' => $qrCodeUrl,
			'personal' => $personal
		]);
	}
	
	public function actionPrintSertifikat()
	{
		$this->layout = '/print';

		$idLoan = Yii::$app->request->get('id_loan');
		
		$batch = Batch::findOne(['id' => $id]);
		$policy = Policy::findOne(['policy_no' => $batch->policy_no]);
		$quotation = Quotation::findOne(['id' => $policy->quotation_id]);
		$partner = Partner::findOne(['id' => $quotation->partner_id]);
		$quotationProduct = QuotationProduct::findOne(['quotation_id' => $policy->quotation_id]);
		$product = Product::findOne(['id' => $quotationProduct->product_id]);

		$member = Member::findOne(['id_loan' => $idLoan]);
		$personal = personal :: findOne(['personal_no' => $member->personal_no]);

		$signature = Signature::findOne(['id' => 1]);

		$qrCodeFilename = 'policy-' . $id . '.png';
		$qrCode = (new QrCode(Url::base(true) . '/member/print-signature/?id=' . $id . '&member_status=' . $memberStatus))
			->setSize(75)
			->setMargin(5);
		$qrCode->writeFile(\Yii::getAlias('@webroot') . '/uploads/signature/' . $qrCodeFilename);
		$qrCodeUrl = Url::base() . Signature::PICTURE_PATH . $qrCodeFilename;

		return $this->render('print', [
			'member' => $member,
			'signature' => $signature,
			'qrCodeUrl' => $qrCodeUrl,
			'personal' => $personal
		]);
	}

	public function actionExport($id)
	{
		if (
			Yii::$app->user->isGuest
			|| !User::findIdentityByAccessToken(Yii::$app->user->identity->access_token)
		) {
			return $this->goHome();
		}

		$memberStatus = Yii::$app->request->get('member_status');

		$batch = Batch::findOne(['id' => $id]);

		$members = Member::getAll([
			'policy_no' => $batch->policy_no,
			'batch_no' => $batch->batch_no,
			'member_status' => $memberStatus,
		]);

		$objPHPExcel = new \PHPExcel();
		$objPHPExcel->getActiveSheet()->getPageSetup()->setOrientation(\PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
		$objPHPExcel->getActiveSheet()->getPageSetup()->setPaperSize(\PHPExcel_Worksheet_PageSetup::PAPERSIZE_FOLIO);

		$objPHPExcel->getActiveSheet()->setCellValue('A1', 'NO');
		$objPHPExcel->getActiveSheet()->setCellValue('B1', 'NO PESERTA');
		$objPHPExcel->getActiveSheet()->setCellValue('C1', 'NAMA PESERTA');
		$objPHPExcel->getActiveSheet()->setCellValue('D1', 'TGL LAHIR');
		$objPHPExcel->getActiveSheet()->setCellValue('E1', 'USIA');
		$objPHPExcel->getActiveSheet()->setCellValue('F1', 'TGL MULAI');
		$objPHPExcel->getActiveSheet()->setCellValue('G1', 'TGL AKHIR');
		$objPHPExcel->getActiveSheet()->setCellValue('H1', 'UP AS POKOK');
		$objPHPExcel->getActiveSheet()->setCellValue('I1', 'PREMI');
		$objPHPExcel->getActiveSheet()->setCellValue('J1', 'EM');
		$objPHPExcel->getActiveSheet()->setCellValue('K1', 'TOTAL PREMI');

		$baseRow = 2;
		$i = 1;
		foreach ($members as $member) {
			$objPHPExcel->getActiveSheet()->setCellValue('A' . $baseRow, $i);
			$objPHPExcel->getActiveSheet()->setCellValue('B' . $baseRow, $member['member_no']);
			$objPHPExcel->getActiveSheet()->setCellValue('C' . $baseRow, $member['name']);
			$objPHPExcel->getActiveSheet()->setCellValue('D' . $baseRow, $member['birth_date']);
			$objPHPExcel->getActiveSheet()->setCellValue('E' . $baseRow, $member['age']);
			$objPHPExcel->getActiveSheet()->setCellValue('F' . $baseRow, $member['start_date']);
			$objPHPExcel->getActiveSheet()->setCellValue('G' . $baseRow, $member['end_date']);
			$objPHPExcel->getActiveSheet()->setCellValue('H' . $baseRow, $member['sum_insured']);
			$objPHPExcel->getActiveSheet()->setCellValue('I' . $baseRow, $member['gross_premium']);
			$objPHPExcel->getActiveSheet()->setCellValue('J' . $baseRow, $member['em_premium']);
			$objPHPExcel->getActiveSheet()->setCellValue('K' . $baseRow, $member['nett_premium']);

			$baseRow++;
			$i++;
		}

		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="member-export.xlsx"');
		header('Cache-Control: max-age=0');
		$objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, "Excel2007");
		$objWriter->save('php://output');
		exit;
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
		
	
		
		$user= Yii::$app->user->identity->id;
		// echo $user;
		$batch = Batch::findOne(['id' => $id]);
		$policy = Policy::findOne(['policy_no' => $batch->policy_no]);
		$quotationProduct = QuotationProduct::findOne(['quotation_id' => $policy->quotation_id]);
		$product = Product::findOne(['id' => $quotationProduct->product_id]);
		$partner = Partner::findOne(['id' => $policy->partner_id]);
		$personals = $this->findPersonal($batch->policy_no, $batch->batch_no);

		$params = [
			'policy_no' => $batch->policy_no,
			'batch_no' => $batch->batch_no,
			'member_id' => Yii::$app->request->get('member_id'),
			'birth_date' => Yii::$app->request->get('birth_date'),
			'start_date' => Yii::$app->request->get('start_date'),
			'end_date' => Yii::$app->request->get('end_date'),
			'status' => Yii::$app->request->get('status'),
			'member_status' => Yii::$app->request->get('member_status'),
			'reas_status' => Yii::$app->request->get('reas_status'),
			'is_accumulated' => Yii::$app->request->get('is_accumulated'),
			'total_show' => Yii::$app->request->get('total_show'),
		];

		$totalMember = Member::countAll($params);

		$pageSize = ($params['total_show'] > 100) ? Member::PAGE_SIZE : $params['total_show'];
		$pagination = new Pagination([
			'totalCount' => $totalMember,
			'pageSize' => $pageSize,
			'pageSizeParam' => false,
		]);

		$params = array_merge($params, [
			'offset' => $pagination->offset,
			'limit' => $pagination->limit,
			'sort' => SORT_ASC,
		]);

		$members = Member::getAll($params);

		return $this->render('view', [
			'batch' => $batch,
			'product' => $product,
			'members' => $members,
			'partner' => $partner,
			'personals' => $personals,
			'pagination' => $pagination,
			'user' => $user,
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
		
		$model = new Member();
		$personal = new Personal();
		
		if (!$model->load(Yii::$app->request->post()) || 
			!$personal->load(Yii::$app->request->post())) {

			return $this->render('create', [
				'model' => $model,
				'personal' => $personal,
			]);
		}
		
		$policyNo = $model->policy_no;
		$id_loan = $model->id_loan;
		$name = $personal->name;
		$birth_date = $personal->birth_date;
		$start_date = $model->start_date;
		$end_date = $model->end_date;
		$sum_insured = $model->sum_insured;
		$phone = $personal->phone;
		$address = $personal->address;
		$id_card_no = $personal->id_card_no;
		
		$currentDate = new \DateTime();
		$tinggi_badan = $model->tinggi_badan;
		$berat_badan = $model->berat_badan;
		
		
		
		$keadaan_sehat = $model->keadaan_sehat;
		$pernah_dirawat = $model->pernah_dirawat;
	    $ket_pernah_dirawat = $model->ket_pernah_dirawat;
		
		$jenis_penyakit = $model->jenis_penyakit;
		$ket_nama_penyakit = $model->ket_nama_penyakit;
	    $riwayat_penyakit_keluarga =  $model->riwayat_penyakit_keluarga ;
		
		$perokok = $model->perokok;
		$ket_perbatang_rokok = $model->ket_perbatang_rokok;
	    $olahraga_resiko_tinggi =  $model->olahraga_resiko_tinggi ;
		
		$keadaan_hamil = $model->keadaan_hamil;
		$ket_hamil = $model->ket_hamil;
		
		$tinggiMeter = $tinggi_badan / 100;
		$bmi = ($tinggiMeter > 0) ? $berat_badan / ($tinggiMeter * $tinggiMeter) : 0;
		
		$bmiKategori = '';
		if ($bmi < 18.5) 
		{
			$bmiKategori = 'Berat badan kurang';
		} 
		else if ($bmi >= 18.5 && $bmi <= 24.9)
		{
			$bmiKategori = 'Ideal';
		} 
		else if ($bmi >= 25 && $bmi <= 29.9) 
		{
			$bmiKategori = 'Overweight';
		} 
		else if ($bmi >= 30 && $bmi <= 34.9) 
		{
			$bmiKategori = 'Obesitas kelas 1';
		}
		else if ($bmi >= 35 && $bmi <= 39.9) 
		{
			$bmiKategori = 'Obesitas kelas 2';
		} 		
		else if ($bmi >= 40) {
			$bmiKategori = 'Obesitas kelas 3';
		}
		
		$extraPercentage = 0;

		if ($bmi < 18.5) {

			$extraPercentage = 10;

		} elseif ($bmi >= 25 && $bmi <= 29.9) {

			$extraPercentage = 15;

		} elseif ($bmi >= 30 && $bmi <= 34.9) {

			$extraPercentage = 25;

		} elseif ($bmi >= 35 && $bmi <= 39.9) {

			$extraPercentage = 50;

		} elseif ($bmi >= 40) {

			$extraPercentage = 100;

		}

		
		
		$policy = Policy::findOne(['policy_no' => $policyNo]);
		
		if (!$policy) {
			Yii::$app->session->setFlash('error', 'Policy not found');
			return $this->redirect(['index']);
		}
        
		$quotation = Quotation::findOne(['id' => $policy->quotation_id]);
        $quotationCommission = QuotationCommission::findOne(['quotation_id' => $policy->quotation_id]);
        $quotationProduct = QuotationProduct::findOne(['quotation_id' => $policy->quotation_id]);
		
		
		$age = Member::getAge($quotation->age_calculate, $birth_date, $start_date);
		$term = Member::getTerm($quotation->rate_type, $start_date, $end_date);	
		
		$quotationUwLimit = QuotationUwLimit::find()
					->where(['quotation_id' => $policy->quotation_id])
					->andWhere(['<=', 'min_age', $age])
					->andWhere(['>=', 'max_age', $age])
					->andWhere(['<=', 'min_si', $sum_insured])
					->andWhere(['>=', 'max_si', $sum_insured])
					->one();
					
		if (!$quotationUwLimit) {
			Yii::$app->session->setFlash('error', 'UW Limit not found');
			return $this->redirect(['index']);
		}
        $termYear = ($quotation->rate_type == \app\models\RateType::RATE_ROUND_UP) ? ceil($term / 12) : floor($term / 12);

        if ($quotationProduct->rate_type == \app\models\ProductRateType::AGE_TERM) {
            $quotationRate = QuotationRate::findOne([
                'quotation_id' => $policy->quotation_id,
                'age' => $age,
                'term' => $term
            ]);
        } else {
            $quotationRate = QuotationRate::findOne([
                'quotation_id' => $policy->quotation_id,
                'term' => ($quotationProduct->period_type == \app\models\PeriodType::ANNUALLY) ? $termYear : $term
            ]);
        }

		if (!$quotationRate) {
				Yii::$app->session->setFlash('error', 'Rate not found');
				return $this->redirect(['index']);
			}
		
		$status = Member::MEMBER_STATUS_PENDING;
				if ($quotationUwLimit->medical_code == 'GOA' || $quotationUwLimit->medical_code == 'FC') {
					$status = Member::MEMBER_STATUS_INFORCE;
				}
		
		$batch = Batch::find()->where(['policy_no' => $policy->policy_no])->orderBy(['id' => SORT_DESC])->one();
		if ($batch != null) {
			$batchNo = (int)$batch->batch_no + 1;
		} else {
			$batchNo = 1;
		}
		
        $totalPremium = $sum_insured * $quotationRate->rate / 1000;
		$extraPremium = $totalPremium * $extraPercentage / 100;

		
		$personal->personal_no = Personal::generatePersonalNo($name, $birth_date);
		$personal->name = $name;
		$personal->birth_date = $birth_date;
		$personal->id_card_no = $id_card_no;
		$personal->address = $address;
		if (!$personal->save(false)) {
			Yii::$app->session->setFlash('error', "Error while saving Batch");
			return $this->redirect(['create']);
		}
		
		$model->policy_no = $policy->policy_no;
		$model->personal_no = Personal::generatePersonalNo($name, $birth_date);;
		$model->batch_no = str_pad($batchNo, 6, '0', STR_PAD_LEFT);
		$model->age = $age;
		$model->member_name = $name;
		$model->date_of_birth = $birth_date;
		$model->start_date = $start_date;
		$model->end_date = $end_date;
		$model->term = $term;
		$model->sum_insured = $sum_insured;
		$model->total_si = $sum_insured;
		$model->total_premium = $totalPremium;
		$model->rate_premi = $quotationRate->rate;
		$model->gross_premium = $totalPremium;
		$model->basic_premium = $totalPremium;
		$model->discount_premium = $totalPremium;
		$model->nett_premium = $totalPremium;
		$model->medical_code = $quotationUwLimit->medical_code;
		$model->extra_premium = $extraPremium ?? 0;
		$model->member_status = $status;
		$model->id_loan = $id_loan;
		$model->created_by = Yii::$app->user->identity->id;
        $model->created_at = $currentDate->format('Y-m-d H:i:s');
		
		$model->bmi = round($bmi, 2);
		$model->bmi_kategori = $bmiKategori;
		$model->tinggi_badan = $tinggi_badan;
	    $model->berat_badan = $berat_badan ;
		
		$rate = $quotationRate->rate;
		$uw =$quotationUwLimit->medical_code;
		
		$model->keadaan_sehat = $keadaan_sehat;
		$model->pernah_dirawat = $pernah_dirawat;
	    $model->ket_pernah_dirawat = $ket_pernah_dirawat ;
		
		$model->jenis_penyakit = $jenis_penyakit;
		$model->ket_nama_penyakit = $ket_nama_penyakit;
	    $model->riwayat_penyakit_keluarga = $riwayat_penyakit_keluarga ;
		
		$model->perokok = $perokok;
		$model->ket_perbatang_rokok = $ket_perbatang_rokok;
	    $model->olahraga_resiko_tinggi = $olahraga_resiko_tinggi ;
		
		$model->keadaan_hamil = $keadaan_hamil;
		$model->ket_hamil = $ket_hamil;
	 
		
		
        if (!$model->save(false)) {
            Yii::$app->session->setFlash('error', "Error while saving");
            return $this->render('create', [
                'model' => $model,
            ]);
        }
		
		
		// $response = $model->callAPIPostMemberLogin();
				// $token = $response['token'];
				// $policy_number = $policy->policy_no;;
				// // var_dump($token);
						
				// // $model_member = new Member();
				// $response_member = $model->callAPIPostMemberPush($token,$policy_number,$name,$birth_date,$start_date,$end_date,$sum_insured,$totalPremium,$rate,$uw);
						
						 // // var_dump($response_member);
						
					// if (!empty($response_member) && $response_member['code'] !== '200') {
						// // var_dump($response_member);
						// die;
						// Yii::$app->session->setFlash('error', "Error while Calling API, " . ($response_member['batch_id'] ?? '')
						// );

					// }
		
		
		$batch = new Batch();
		$batch->batch_no = str_pad($batchNo, 6, '0', STR_PAD_LEFT);
		$batch->policy_no = $policy->policy_no;
		$batch->total_member = 1;
		$batch->total_member_accepted = 0;
		$batch->total_member_pending = 0;
		$batch->total_up = $sum_insured;
		$batch->total_gross_premium =  $totalPremium;
		$batch->total_discount_premium =  0;
		$batch->total_extra_premium = 0;
		$batch->total_saving_premium = $totalPremium;
		$batch->total_nett_premium =  $totalPremium;
		$batch->status = $status;
		$batch->created_by = Yii::$app->user->identity->id;
        $batch->created_at = $currentDate->format('Y-m-d H:i:s');
		if (!$batch->save(false)) {
			Yii::$app->session->setFlash('error', "Error while saving Batch");
			return $this->redirect(['create']);
		}

        Yii::$app->session->setFlash('success', "Successfully saved");
        return $this->redirect(['index']);
    }
	
	public function actionCalculatePremium()
	{
		Yii::$app->response->format = Response::FORMAT_JSON;

		$request = Yii::$app->request;

		$policyNo   = $request->post('policy_no');
		$birthDate  = $request->post('birth_date');
		$startDate  = $request->post('start_date');
		$endDate    = $request->post('end_date');
		$sumInsured = (float) $request->post('sum_insured');

		// Ambil tinggi dan berat badan
		$tinggiBadan = (float) $request->post('tinggi_badan');
		$beratBadan  = (float) $request->post('berat_badan');

		if (
			!$policyNo ||
			!$birthDate ||
			!$startDate ||
			!$endDate ||
			$sumInsured <= 0 ||
			$tinggiBadan <= 0 ||
			$beratBadan <= 0
		) {
			return [
				'success' => false,
				'message' => 'Incomplete data'
			];
		}

		$tinggiMeter = $tinggiBadan / 100;
		$bmi = $beratBadan / ($tinggiMeter * $tinggiMeter);

		$policy = Policy::findOne(['policy_no' => $policyNo]);

		if (!$policy) {
			return [
				'success' => false,
				'message' => 'Policy not found'
			];
		}

		$quotation = Quotation::findOne([
			'id' => $policy->quotation_id
		]);

		$quotationCommission = QuotationCommission::findOne([
			'quotation_id' => $policy->quotation_id
		]);

		$quotationProduct = QuotationProduct::findOne([
			'quotation_id' => $policy->quotation_id
		]);

		if (!$quotation || !$quotationCommission || !$quotationProduct) {
			return [
				'success' => false,
				'message' => 'Quotation data incomplete'
			];
		}

		$age = Member::getAge(
			$quotation->age_calculate,
			$birthDate,
			$startDate
		);

		$term = Member::getTerm(
			$quotation->rate_type,
			$startDate,
			$endDate
		);

		$quotationUwLimit = QuotationUwLimit::find()
			->where(['quotation_id' => $policy->quotation_id])
			->andWhere(['<=', 'min_age', $age])
			->andWhere(['>=', 'max_age', $age])
			->andWhere(['<=', 'min_si', $sumInsured])
			->andWhere(['>=', 'max_si', $sumInsured])
			->one();

		$termYear = (
			$quotation->rate_type == \app\models\RateType::RATE_ROUND_UP
		) ? ceil($term / 12) : floor($term / 12);

		if ($quotationProduct->rate_type == \app\models\ProductRateType::AGE_TERM) {

			$quotationRate = QuotationRate::findOne([
				'quotation_id' => $policy->quotation_id,
				'age' => $age,
				'term' => $term
			]);

		} else {

			$quotationRate = QuotationRate::findOne([
				'quotation_id' => $policy->quotation_id,
				'term' => (
					$quotationProduct->period_type == \app\models\PeriodType::ANNUALLY
				) ? $termYear : $term
			]);
		}

		if (!$quotationRate) {
			return [
				'success' => false,
				'message' => 'Rate not found'
			];
		}

		$totalPremium = $sumInsured * $quotationRate->rate / 1000;
		$discount = $totalPremium * $quotationCommission->discount / 100;
		$nettPremium = $totalPremium - $discount;

		$extraPercentage = 0;

		if ($bmi < 18.5) {

			$extraPercentage = 10;

		} elseif ($bmi >= 25 && $bmi <= 29.9) {

			$extraPercentage = 15;

		} elseif ($bmi >= 30 && $bmi <= 34.9) {

			$extraPercentage = 25;

		} elseif ($bmi >= 35 && $bmi <= 39.9) {

			$extraPercentage = 50;

		} elseif ($bmi >= 40) {

			$extraPercentage = 100;

		}

		$extraPremium = $totalPremium * $extraPercentage / 100;
		$net_premi = $totalPremium + $extraPremium ;

		return [
			'success' => true,
			'age'  => $age,
			'term'  => $term,
			'premium' => $totalPremium,
			'premium_formatted' => 'Rp ' . number_format($totalPremium, 0, ',', '.'),
			'rate' => $quotationRate->rate,
			'uw_limit' => $quotationUwLimit
				? $quotationUwLimit->medical_code
				: '-',

			'bmi' => round($bmi, 2),
			'extra_percentage' => $extraPercentage,
			'extra_premium' => $extraPremium,
			'extra_premium_formatted' => 'Rp ' . number_format(
				$extraPremium,
				0,
				',',
				'.'
			),
			// 'nett_premium' => $nettPremium,
			'net_premium' => $net_premi,
			'net_formatted' => 'Rp ' . number_format($net_premi, 0, ',', '.'),
		];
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
						'term' => $term
					]);
				} else {
					$quotationRate = QuotationRate::findOne([
						'quotation_id' => $policy->quotation_id,
						'term' => ($quotationProduct->period_type == PeriodType::ANNUALLY) ? $termYear : $term
					]);
				}
				
				// var_dump($quotationRate);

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
					
					// var_dump($quotationUwLimit);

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
				// if ($accStatus != '' || $statusReason != '') {
					// $status = Member::MEMBER_STATUS_PENDING;
				// }
				
			
				$name = $sheetData[$baseRow]['D'];
				$dob = $birthDate;
				$tgl_mulai = Utils::convertDateToYmd($sheetData[$baseRow]['J']);
				$tgl_selesai = Utils::convertDateToYmd($sheetData[$baseRow]['K']);
				$jenis_kelamin = '-';
				$Up = $sumInsured;
				$premi = $totalPremium;
				$rate = $quotationRate->rate;
				
				$model = new Member();
				$response = $model->callAPIPostMemberLogin();
				$token = $response['token'];
				$policy_number = $batch->policy_no = $policyNo;;
				// var_dump($token);
						
				// $model_member = new Member();
				$response_member = $model->callAPIPostMemberPush($token,$policy_number,$name,$dob,$tgl_mulai,$tgl_selesai,$UP,$premi,$rate);
						
						 // var_dump($response_member);
						
					if (!empty($response_member) && $response_member['code'] !== '200') {
						// var_dump($response_member);
						die;
						Yii::$app->session->setFlash('error', "Error while Calling API, " . ($response_member['batch_id'] ?? '')
						);

						return $this->redirect([
							'view',
							'id' => Yii::$app->request->post('batch_id'),
						]);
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
		
		// var_dump($members);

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
	
		yii::$app->session->setflash('success', "successfully uploaded");
		return $this->redirect([
			'view',
			'id' => $batch->id
		]);
	}

	public function actionUploadExisting()
	{
		if (
			Yii::$app->user->isGuest
			|| !User::findIdentityByAccessToken(Yii::$app->user->identity->access_token)
		) {
			return $this->goHome();
		}
		$batchId = Yii::$app->request->post('id');
		$batchNo = Yii::$app->request->post('batch_no');
		$policyNo = Yii::$app->request->post('policy_no');
		
		$model = Member::findOne(['id' => Yii::$app->request->post('id')]);
		// $$batchId = Yii::$app->request->post('id'); = Member::findOne(['batch_no' => $batchNo, 'policy_no' => $policyNo]);
		
		
		// $batchNo = batch::findOne(['batch_no' => $model->batch_no, 'policy_no' => $model->policy_no]);
		
		// var_dump($batchNo);
		// $batchId = batch::findOne(['id' => $batchNo->id]);
		
		
		
        $model->file_upload = UploadedFile::getInstanceByName('files_medis');
     

        if ($model->file_upload != null) {
            if (!$model->uploadspk(false)) {
                Yii::$app->session->setFlash('error', "Error while uploading member");
                return $this->render('update', [
                    'model' => $model,
                ]);
            }
        }

        if (!$model->save(false)) {
            Yii::$app->session->setFlash('error', "Error while saving");
            // return $this->redirect(['view', 'id' => Yii::$app->request->post('id')]);
			return $this->redirect(['create']);
        }
		
		Yii::$app->session->setFlash('success', "Successfully uploaded");
		return $this->redirect([
			'view',
			'id' => Yii::$app->request->post('batch_id'),
		]);
	}

	public function actionUpdate($id)
	{
		if (
			Yii::$app->user->isGuest ||
			!User::findIdentityByAccessToken(Yii::$app->user->identity->access_token)
		) {
			return $this->goHome();
		}

		$model = Member::findOne($id);
		
		// var_dump($model); die;

		if ($model == null) {
			Yii::$app->session->setFlash('error', "Data not found");
			return $this->redirect(['index']);
		}

		$personal = Personal::findOne(['personal_no' => $model->personal_no]);

		return $this->render('update', [
			'model' => $model,
			'personal' => $personal,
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

		$batch = Batch::findOne([
			'batch_no' => $model->batch_no,
			'policy_no' => $model->policy_no
		]);
		if ($batch == null) {
			Yii::$app->session->setFlash('error', "Batch not found");
			return $this->redirect([
				'view',
				'id' => Yii::$app->request->post('batch_id'),
			]);
		}

		$personal = Personal::findOne(['personal_no' => $model->personal_no]);
		if ($personal == null) {
			Yii::$app->session->setFlash('error', "Personal not found");
			return $this->redirect([
				'view',
				'id' => Yii::$app->request->post('batch_id'),
			]);
		}

		$policy = Policy::findOne(['policy_no' => $model->policy_no]);
		if ($policy == null) {
			Yii::$app->session->setFlash('error', "Policy not found");
			return $this->redirect([
				'view',
				'id' => Yii::$app->request->post('batch_id'),
			]);
		}

		$quotation = Quotation::findOne(['id' => $policy->quotation_id]);
		if ($quotation == null) {
			Yii::$app->session->setFlash('error', "Quotation not found");
			return $this->redirect(['create']);
		}

		$quotationCommission = QuotationCommission::findOne(['quotation_id' => $policy->quotation_id]);
		if ($quotationCommission == null) {
			Yii::$app->session->setFlash('error', "Quotation not found");
			return $this->redirect(['create']);
		}

		$quotationProduct = QuotationProduct::findOne(['quotation_id' => $policy->quotation_id]);
		if ($quotationProduct == null) {
			Yii::$app->session->setFlash('error', "Quotation Product not found");
			return $this->redirect(['create']);
		}

		$dateTime = new \DateTime();
		$currentDateTime = $dateTime->format('Y-m-d H:i:s');

		$rateEm = '';
		$emPremium = '';
		if (Yii::$app->request->post('em_type') != null) {
			if (Yii::$app->request->post('em_type') == Member::EM_MANUAL) {
				$emPremium = $model->total_premium * Yii::$app->request->post('percentage_em') / 100;
			} else if (Yii::$app->request->post('em_type') == Member::EM_FROM_PRODUCT) {
				$termYear = floor($model->term / 12);
				$productEm = ProductEm::find()
					->where([
						'product_id' => $quotationProduct->product_id,
						'percentage' => Yii::$app->request->post('percentage_em'),
						'age' => $model->age,
						'term' => $termYear
					])
					->one();
				$rateEm = $productEm->em;
				$emPremium = $model->total_premium * Yii::$app->request->post('percentage_em') / 100 * $rateEm;
			}
		}

		$term = Member::getTerm($quotation->rate_type, Yii::$app->request->post('start_date'), Yii::$app->request->post('end_date'));
		$age = Member::getAge($quotation->age_calculate, Yii::$app->request->post('birth_date'), Yii::$app->request->post('start_date'));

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

		$quotationUwLimit = QuotationUwLimit::find()
			->where(['quotation_id' => $policy->quotation_id])
			->andWhere(['<=', 'min_age', $age])
			->andWhere(['>=', 'max_age', $age])
			->andWhere(['<=', 'min_si', Yii::$app->request->post('sum_insured')])
			->andWhere(['>=', 'max_si', Yii::$app->request->post('sum_insured')])
			->one();

		$totalPremium = Yii::$app->request->post('sum_insured') * $quotationRate->rate / 1000;
		$grossPremium = $totalPremium;
		$basicPremium = $totalPremium;
		$discount = $totalPremium * $quotationCommission->discount / 100;
		$nettPremium = $totalPremium - $discount;

		$statusReason = '';
		if ($age < $quotationTc->min_age || $age > $quotationTc->max_age) {
			$statusReason .= "Age does not meet the requirements\n";
		}
		if ($termYear > $quotationTc->max_term) {
			$statusReason .= "Term does not meet the requirements\n";
		}
		if (Yii::$app->request->post('sum_insured') > $quotationTc->max_si) {
			$statusReason .= "SI does not meet the requirements\n";
		}
		if ($totalPremium < $quotationTc->min_premi) {
			$statusReason .= "Premi does not meet the requirements\n";
		}
		if ($quotationUwLimit->medical_code == '') {
			$statusReason .= "Medical does not meet the requirements\n";
		}
		if ($statusReason != '') {
			$status = Member::MEMBER_STATUS_PENDING;
		}

		$em = ($emPremium == '') ? 0 : $emPremium;
		$batch->total_up = $batch->total_up - $model->sum_insured + Yii::$app->request->post('sum_insured');
		$batch->total_gross_premium = $batch->total_gross_premium - $model->gross_premium + $grossPremium;
		$batch->total_discount_premium = $batch->total_discount_premium - $model->discount_premium + $discount;
		$batch->total_extra_premium = $batch->total_extra_premium;
		$batch->total_saving_premium = $batch->total_saving_premium;
		$batch->total_nett_premium = $batch->total_nett_premium - $model->nett_premium + $nettPremium + $em;
		if (!$batch->save(false)) {
			Yii::$app->session->setFlash('error', "Error while saving Batch");
			return $this->redirect(['create']);
		}

		$model->age = $age;
		$model->term = $term;
		$model->start_date = Yii::$app->request->post('start_date');
		$model->end_date = Yii::$app->request->post('end_date');
		$model->sum_insured = Yii::$app->request->post('sum_insured');
		$model->total_si = Yii::$app->request->post('sum_insured');
		$model->total_premium = $totalPremium;
		$model->rate_premi = $quotationRate->rate;
		$model->gross_premium = $grossPremium;
		$model->basic_premium = $basicPremium;
		$model->discount_premium = $discount;
		$model->nett_premium = $nettPremium;
		$model->medical_code = Yii::$app->request->post('medical_code');
		$model->em_type = Yii::$app->request->post('em_type');
		$model->percentage_em = Yii::$app->request->post('percentage_em');
		$model->rate_em = $rateEm;
		$model->em_premium = $emPremium;
		$model->member_status = Yii::$app->request->post('member_status');
		$model->status_reason = $statusReason;
		$model->em_notes = Yii::$app->request->post('em_notes');
		$model->uw_notes = Yii::$app->request->post('uw_notes');
		$model->updated_at = $currentDateTime;
		$model->updated_by = Yii::$app->user->identity->id;
		if (!$model->save(false)) {
			Yii::$app->session->setFlash('error', "Error while saving");
			return $this->redirect([
				'view',
				'id' => Yii::$app->request->post('batch_id'),
			]);
		}

		$personal->name = Yii::$app->request->post('name');
		$personal->birth_date = Yii::$app->request->post('birth_date');
		if (!$personal->save(false)) {
			Yii::$app->session->setFlash('error', "Error while saving personal");
			return $this->redirect([
				'view',
				'id' => Yii::$app->request->post('batch_id'),
			]);
		}

		Yii::$app->session->setFlash('success', "Member Successfully saved");
		return $this->redirect([
			'view',
			'id' => Yii::$app->request->post('batch_id'),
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

		$batch = Batch::findOne(['id' => $id]);
		if ($batch == null) {
			Yii::$app->session->setFlash('error', "Batch not found");
			return $this->redirect(['index']);
		}

		$policy = Policy::findOne(['policy_no' => $batch->policy_no]);
		if ($policy == null) {
			Yii::$app->session->setFlash('error', "Policy not found");
			return $this->redirect(['index']);
		}

		$quotation = Quotation::findOne(['id' => $policy->quotation_id]);
		if ($quotation == null) {
			Yii::$app->session->setFlash('error', "Quotation not found");
			return $this->redirect(['index']);
		}

		$tc = QuotationTc::findOne(['quotation_id' => $policy->quotation_id]);
		if ($tc == null) {
			Yii::$app->session->setFlash('error', "TC not found");
			return $this->redirect(['index']);
		}

		$commission = QuotationCommission::findOne(['quotation_id' => $policy->quotation_id]);
		if ($commission == null) {
			Yii::$app->session->setFlash('error', "Commission not found");
			return $this->redirect(['index']);
		}

		$totalAccepted = 0;
		$totalUp = 0;
		$totalGrossPremium = 0;
		$totalDiscountPremium = 0;
		$totalExtraPremium = 0;
		$totalSavingPremium = 0;
		$totalNettPremium = 0;
		$members = Member::find()
			->where([
				'batch_no' => $batch->batch_no,
				'policy_no' => $batch->policy_no,
				'member_status' => Member::MEMBER_STATUS_INFORCE
			])
			->all();
			
			
		$existingMemberTotal = Member::find()
			->where([
				'and',
				['policy_no' => $batch->policy_no],
				['!=', 'member_no', '']
			])
			->count();
		if ($batch->policy_no == '1032212000464') {
			$runningNo = $existingMemberTotal + 2;
		} else if ($batch->policy_no == '1032210000446') {
			$runningNo = $existingMemberTotal + 3;
		} else {
			$runningNo = $existingMemberTotal + 1;
		}
		foreach ($members as $member) {
			
			$id= $member->id;
			// $url = 'http://localhost/BestPro/member/print?id=$id';
			$url = "http://localhost/BestPro/member/print?id=$id";
			var_dump($url);
			
			$stncDate = Member::getStnc($member->start_date, $tc->retroactive);

			$member->member_no = Member::generateMemberNo($runningNo, $batch->policy_no);
			$member->status = Member::STATUS_INFORCE;
			$member->stnc_date = $stncDate;
			$member->member_status = Member::MEMBER_STATUS_INFORCE;
			$member->e_certifikat=$url;
			$member->save(false);
			$totalAccepted++;
			$totalUp += $member->sum_insured;
			$totalGrossPremium += $member->gross_premium;
			$totalDiscountPremium += $member->discount_premium;
			$totalExtraPremium += $member->extra_premium;
			$totalSavingPremium += $member->saving_premium;
			$totalNettPremium += $member->nett_premium;
			$runningNo++;
		}

		$currentDate = new \DateTime();
		$updatedAt = $currentDate->format('Y-m-d H:i:s');
		$updatedBy = Yii::$app->user->identity->id;

		$batch->total_member_accepted = $totalAccepted;
		$batch->total_member_pending = $batch->total_member - $totalAccepted;
		$batch->total_up = $totalUp;
		$batch->total_gross_premium = $totalGrossPremium;
		$batch->total_discount_premium = $totalDiscountPremium;
		$batch->total_extra_premium = $totalExtraPremium;
		$batch->total_saving_premium = $totalSavingPremium;
		$batch->total_nett_premium = $totalNettPremium;
		$batch->status = ($batch->total_member_pending > 0) ? Batch::STATUS_PENDING : Batch::STATUS_CLOSED;
		$batch->updated_at = $updatedAt;
		$batch->updated_by = $updatedBy;
		if (!$batch->save(false)) {
			Yii::$app->session->setFlash('error', "Error while saving");
			return $this->redirect(['view', 'id' => $id]);
		}

		$newestId = 1;
		$billing = Billing::find()->orderBy(['id' => SORT_DESC])->one();
		if ($billing != null) {
			$newestId = $billing->id + 1;
		}

		$billingCount = Billing::find()->where([
			'policy_no' => $batch->policy_no,
			'YEAR(invoice_date)' => date("Y")
		])->count();

		$administrationCost = $tc->administration_cost;
		$policyCost = $tc->policy_cost;
		$memberCardCost = $tc->member_card_cost;
		$certificateCost = $tc->certificate_cost;
		$stampCost = $tc->stamp_cost;
		$existingBilling = Billing::find()->where([
			'policy_no' => $batch->policy_no
		])->one();
		if ($existingBilling != null) {
			$administrationCost = 0;
			$policyCost = 0;
			$memberCardCost = 0;
			$certificateCost = 0;
			$stampCost = 0;
		}

		$regNoParams = [
			'id' => $newestId,
			'policy_no' => $batch->policy_no,
			'month' => date("n")
		];

		$invoiceNoParams = [
			'id' => $billingCount + 1,
			'policy_no' => $batch->policy_no,
			'month' => date("n")
		];

		$billing = new Billing();
		
		// $billing->created_by = Yii::$app->user->identity->id;
		$billing->created_by = $batch->created_by;
		$billing->policy_no = $batch->policy_no;
		$billing->batch_no = $batch->batch_no;
		$billing->reg_no = Billing::generateRegNo($regNoParams);
		$billing->invoice_no = Billing::generateInvoiceNo($invoiceNoParams);
		$billing->invoice_date = date("Y-m-d");
		$billing->due_date = Billing::getDueDate($tc->grace_period);
		$billing->accept_date = date("Y-m-d");
		$billing->total_member = $batch->total_member;
		$billing->gross_premium = $batch->total_gross_premium;
		$billing->extra_premium = $batch->total_extra_premium;
		$billing->discount = $batch->total_gross_premium * $commission->discount / 100;
		$billing->nett_premium = $batch->total_nett_premium;
		$billing->handling_fee = $batch->total_gross_premium * $commission->handling_fee / 100;
		if (
			$batch->policy_no == '1032301000471'
			|| $batch->policy_no == '1032211000456'
		) {
			$billing->pph = $billing->handling_fee * $commission->pph / 100;
		} else {
			$billing->pph = ($billing->discount * $commission->pph / 100) + ($billing->handling_fee * $commission->pph / 100);
		}
		$billing->ppn = ($billing->discount * $commission->ppn / 100) + ($billing->handling_fee * $commission->ppn / 100);
		$billing->admin_cost = $administrationCost;
		$billing->policy_cost = $policyCost;
		$billing->member_card_cost = $memberCardCost;
		$billing->certificate_cost = $certificateCost;
		$billing->stamp_cost = $stampCost;
		$billing->total_billing = $billing->gross_premium -
			$billing->discount -
			$billing->handling_fee +
			$billing->pph -
			$billing->ppn +
			$billing->admin_cost +
			$billing->policy_cost +
			$billing->member_card_cost +
			$billing->certificate_cost +
			$billing->stamp_cost;
		$billing->status = Billing::STATUS_UNVERIFIED;
		if (!$billing->save(false)) {
			Yii::$app->session->setFlash('error', "Error while saving billing");
			return $this->redirect(['view', 'id' => $id]);
		}

		Yii::$app->session->setFlash('success', "Successfully Approved");
		return $this->redirect(['view', 'id' => $id]);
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
}
