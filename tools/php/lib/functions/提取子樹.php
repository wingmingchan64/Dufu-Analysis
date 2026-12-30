<?php
/*
 * 提取句碼，坐標中行碼後的値。
 */
use Dufu\Exceptions\InvalidCoordinateException;

function 提取子樹( string $路徑, array &$樹, bool $debug=false ) : array
{
	$pointer = &$樹;
	$steps = explode( ',', $路徑 );
	
	foreach( $steps as $step )
	{
		$pointer = $pointer[ $step ];
	}
	
	return $pointer;
}


?>