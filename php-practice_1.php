<?php
// Q1 変数と文字列
$name = '山本';
echo '私の名前は「'.$name.'」です。';


// Q2 四則演算
$num = 5*4;
echo  $num."\n";
echo ($num/2);


// Q3 日付操作
echo '現在時刻は'.date("Y年m月d日 H時i分s秒").'です。';


// Q4 条件分岐-1 if文
$device =  'mac';
if ($device == 'mac' || $device == 'windows'){
    echo '使用OSは'.$device.'です';
}else{
    echo 'どちらでもありません';
}


// Q5 条件分岐-2 三項演算子
$age = 16;
$message = ($age > 18) ? '成人です' : '未成年です';

echo $message;


// Q6 配列
$kanto = ['千葉','茨城','東京','埼玉','群馬','神奈川','栃木'];
echo $kanto[2].'と'.$kanto[3].'は関東地方の都道府県です。';


// Q7 連想配列-1

$japan = ['東京'=>'新宿区', '神奈川'=>'横浜市', '千葉'=>'千葉市', '埼玉'=>'さいたま市', '栃木'=>'宇都宮市', '群馬'=>'前橋市', '茨城'=>'水戸市',];
foreach ($japan as $capital => $city) {
    echo $city."\n";
}


// Q8 連想配列-2
$capital = '埼玉';
if (isset($japan [$capital])){
    echo $capital.'県の県庁所在地は、'.$japan[$capital].'です。';
}


// Q9 連想配列-3 

$kanto = ['千葉','茨城','東京','埼玉','群馬','神奈川','栃木'];

$japan = ['東京'=>'新宿区', '神奈川'=>'横浜市', '千葉'=>'千葉市', '埼玉'=>'さいたま市', '栃木'=>'宇都宮市', '群馬'=>'前橋市', '茨城'=>'水戸市'];
$japan['山梨'] = '甲府市';
$japan['宮城'] = '仙台市';

foreach ($japan as $aaaa => $city) {
    if (in_array($aaaa, $kanto)){
        echo $aaaa .'の県庁所在地は、'.$city.'です。'."\n";
    }else{
        echo $aaaa .'は関東地方ではありません。'."\n";
    };
}


// Q10 関数-1
function hello($name = 'おむすび')
{
 echo  $name .'さん、こんにちは。' ."\n";
}

hello('ハムスター');
hello();

// Q11 関数-2　
function calcTaxInPrice($price) {
    return $price * 1.1;
}
$price = 1000;
$taxInPrice = calcTaxInPrice($price);
echo $price."円の商品の税込価格は".$taxInPrice.'円です。'; 


// Q12 関数とif文
function distinguishNum($suuji){
if($suuji % 2 == 0) {
return $suuji."は奇数です。"; 
} else {
return $suuji ."は偶数です。";
}
}
echo distinguishNum (11)."\n";
echo distinguishNum (24);


// Q13 関数とswitch文
$test = 'A';

switch ($test) {
    case 'C':
        echo '不合格です。';
        break;

    case 'A':
    case 'B':  // caseは複数まとめて書くことも可能
        echo '合格です。';
        break;

    case 'yellow':
        echo '合格ですが追加課題があります。';
        break;

    default:
        echo'判定不明です。講師に問い合わせてください。';
        break;
}
