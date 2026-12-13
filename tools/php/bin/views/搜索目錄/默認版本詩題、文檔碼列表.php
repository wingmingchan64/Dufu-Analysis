<?php
/*
php H:\github\Dufu-Analysis\tools\php\bin\views\搜索目錄\默認版本詩題、文檔碼列表.php
=>

*/
require_once( 
	dirname( __DIR__, 3 ) . DIRECTORY_SEPARATOR .
	'lib' . DIRECTORY_SEPARATOR . '函式.php' );

$默認詩文檔碼_詩題 = 提取數據結構( 默認詩文檔碼_詩題 );

foreach( $默認詩文檔碼_詩題 as $默文檔碼 => $詩題 )
{
	echo $詩題 . ' ' . $默文檔碼 . ',' . NL;
}

?>