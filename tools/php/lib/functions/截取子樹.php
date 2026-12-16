<?php
function 截取子樹(
	string $著述碼, string $版文檔碼, array $節點s ) : array
{
	$m_tree = 提取後設資料樹( $著述碼, $版文檔碼 );
	$subtree = $m_tree[ $著述碼 ][ $版文檔碼 ];
	$子樹 = array();
	$子樹[ $著述碼 ][ $版文檔碼 ] = array();
	
	foreach( $節點s as $節點 )
	{
		if( in_array( $節點, array_keys( $subtree ) ) )
		{
			$子樹[ $著述碼 ][ $版文檔碼 ][ $節點 ] =
				$subtree[ $節點 ];
		}
	}
	
	return $子樹;
}

?>