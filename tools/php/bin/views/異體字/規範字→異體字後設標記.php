<?php
/*
php H:\github\Dufu-Analysis\tools\php\bin\views\異體字\規範字→異體字後設標記.php 久
*/
declare( strict_types = 1 );

require_once( 
	dirname( __DIR__, 3 ) . DIRECTORY_SEPARATOR .
	'lib' . DIRECTORY_SEPARATOR . '函式.php' );

check_argv( $argv, 2, "必須提供規範字" );
$字 = trim( $argv[ 1 ] );

$異體字表 = 提取數據結構( 異體字 );
$規範字_異體字 = array();

foreach( $異體字表 as $異體字 => $規範字 )
{
	if( !array_key_exists( $規範字, $規範字_異體字 ) )
	{
		$規範字_異體字[ $規範字 ] = array();
	}
	$規範字_異體字[ $規範字 ][] = $異體字;
}

if( array_key_exists( $字, $規範字_異體字 ) )
{
	foreach( $規範字_異體字[ $字 ] as $異體字 )
	{
		echo "{\"from\":\"${字}\",\"to\":\"${異體字}\"}", NL;
	}
}
?>