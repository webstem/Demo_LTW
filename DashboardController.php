<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/StudentModel.php';
class DashboardController {
 private StudentModel $model;
 public function __construct(){ if(session_status()===PHP_SESSION_NONE) session_start(); $this->model=new StudentModel((new Database())->getConnection()); }
 public function handleRequest(): void {
  $action=$_POST['action']??$_GET['action']??'';
  if($action==='logout'){session_destroy();header('Location: index.php');exit;}
  if($action==='login_admin' && $_SERVER['REQUEST_METHOD']==='POST'){ if(hash_equals('admin',trim($_POST['username']??'')) && hash_equals('123456',$_POST['password']??'')){$_SESSION['role']='admin';header('Location: index.php?page=tongquan');exit;} $this->showLogin('admin','Sai tên đăng nhập hoặc mật khẩu.');return; }
  if($action==='login_student' && $_SERVER['REQUEST_METHOD']==='POST'){ $code=trim($_POST['student_code']??'');$student=$this->model->findStudentByCode($code);if($student && hash_equals('1111',$_POST['password']??'')){$_SESSION['role']='student';$_SESSION['student_code']=$code;header('Location: index.php?page=student_home');exit;} $this->showLogin('student','Mã học sinh hoặc mật khẩu không đúng.');return; }
  if(empty($_SESSION['role'])){ $this->showLanding();return; }
  if($_SESSION['role']==='student'){$this->studentRequest($action);return;}
  if($_SESSION['role']!=='admin'){session_destroy();$this->showLanding();return;}
  if($action==='save_complaint' && $_SERVER['REQUEST_METHOD']==='POST'){ $this->model->updateComplaint((int)$_POST['complaint_id'],$_POST['status']??'Chờ xử lý',trim($_POST['admin_reply']??''));header('Location: index.php?page=khieunai');exit; }
  if($action==='update_student' && $_SERVER['REQUEST_METHOD']==='POST'){ $this->model->updateStudent((int)$_POST['record_id'],$_POST);header('Location: index.php?page=hocsinh&saved=1');exit; }
  if($action==='delete_student' && $_SERVER['REQUEST_METHOD']==='POST'){ $this->model->deactivateStudent((int)$_POST['record_id']);header('Location: index.php?page=hocsinh&deleted=1');exit; }
  $allowed=['tongquan','hocsinh','ketqua','phantich','baocao','gioithieu','khieunai'];$page=$_GET['page']??'tongquan';if(!in_array($page,$allowed,true))$page='tongquan';
  $filters=['q'=>$_GET['q']??'','sex'=>$_GET['sex']??'','school'=>$_GET['school']??'','subject_id'=>$_GET['subject_id']??'','sort'=>$_GET['sort']??''];
  $data=['page'=>$page,'filters'=>$filters,'stats'=>$this->model->getOverviewStats(),'subjectStats'=>$this->model->getStatsBySubject(),'subjects'=>$this->model->getAllSubjects(),'records'=>$this->model->getRecords($page==='tongquan'?['sort'=>'latest']:$filters),'complaints'=>$page==='khieunai'?$this->model->getAllComplaints():[]];
  if($page==='edit_student'){} $this->renderView($page,$data);
 }
 private function studentRequest(string $action):void { if($action==='send_complaint' && $_SERVER['REQUEST_METHOD']==='POST'){ $type=in_array($_POST['complaint_type']??'', ['Khiếu nại điểm','Báo cáo vấn đề khác'],true)?$_POST['complaint_type']:'Báo cáo vấn đề khác';$title=trim($_POST['title']??'');$body=trim($_POST['body']??'');if($title!==''&&$body!=='')$this->model->saveComplaint($_SESSION['student_code'],$type,$title,$body);header('Location: index.php?page=student_complaints');exit; }
  $code=$_SESSION['student_code'];$records=$this->model->getStudentRecords($code);$complaints=$this->model->getStudentComplaints($code);$student=$this->model->findStudentByCode($code);$page=$_GET['page']??'student_home';if(!in_array($page,['student_home','student_complaints'],true))$page='student_home';require __DIR__.'/../views/pages/'.$page.'.php'; }
 private function showLanding():void{require __DIR__.'/../views/pages/landing.php';}
 private function showLogin(string $type,string $error=''):void{require __DIR__.'/../views/pages/login.php';}
 private function renderView(string $page,array $data):void{extract($data);require __DIR__.'/../views/layouts/header.php';require __DIR__."/../views/pages/{$page}.php";require __DIR__.'/../views/layouts/footer.php';}
}
