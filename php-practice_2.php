<?php
// Q1 tic-tac問題
for ($i = 1; $i <= 100; $i++) {
  if ($i % 4 == 0 && $i % 5 == 0) {
     echo "tic-tac\n";
}elseif ($i % 4 == 0){
   echo "tic\n";
}elseif ($i % 5 == 0){ 
   echo "tac\n";
} else{

echo $i."\n"; 
}
}


// Q2 多次元連想配列
// 問題１
<?php
$personalInfos = [
    [
        'name' => 'Aさん',
        'mail' => 'aaa@mail.com',
        'tel'  => '09011112222'
    ],
    [
        'name' => 'Bさん',
        'mail' => 'bbb@mail.com',
        'tel'  => '08033334444'
    ],
    [
        'name' => 'Cさん',
        'mail' => 'ccc@mail.com',
        'tel'  => '09055556666'
    ],
];
echo "Bさんの電話番号は".$personalInfos[1]['tel']."です。";



// 問題２
$personalInfos = [
    [
        'name' => 'Aさん',
        'mail' => 'aaa@mail.com',
        'tel'  => '09011112222'
    ],
    [
        'name' => 'Bさん',
        'mail' => 'bbb@mail.com',
        'tel'  => '08033334444'
    ],
    [
        'name' => 'Cさん',
        'mail' => 'ccc@mail.com',
        'tel'  => '09055556666'
    ],
];
$counter = 1;
foreach($personalInfos as $key) {
    echo $counter."番目の".$key['name']."のメールアドレスは".$key['mail']."で、電話番号は".$key['tel']."です。"."\n";
    $counter++;
}

// 問題３
$personalInfos = [
    [
        'name' => 'Aさん',
        'mail' => 'aaa@mail.com',
        'tel'  => '09011112222'
    ],
    [
        'name' => 'Bさん',
        'mail' => 'bbb@mail.com',
        'tel'  => '08033334444'
    ],
    [
        'name' => 'Cさん',
        'mail' => 'ccc@mail.com',
        'tel'  => '09055556666'
    ],
];
$ageList = [25, 30, 18];
foreach($personalInfos as $key => $value) {
    $personalInfos[$key]['$age']=$ageList[$key];
   
}
var_dump($personalInfos);



// Q3 オブジェクト-1
class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend()
    {
        echo '授業に出席しました。';
    }
}
$student = new Student(120,'山田');
    echo'学籍番号'. $student->studentId . '番の生徒は'. $student->studentName . 'です。';
    
// Q4 オブジェクト-2
class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend($subject)
    {
        echo $this->studentName."は".$subject."の授業に参加しました。学籍番号:".$this->studentId;
    }
}
$yamada = new Student(120,"山田");
$yamada -> attend("PHP");

/ Q5 定義済みクラス
// 問題１
$date = new DateTime('2026-01-04');
$date->sub(new DateInterval('P0Y1M0D'));
echo $date->format('Y-m-d');

// 問題２
$time1 = strtotime('1992-04-25');
$time2 = strtotime('2021-03-02');
echo "あの日から".($time2 - $time1) / (60 * 60 * 24)."経過しました。";
