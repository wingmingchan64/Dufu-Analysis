<?php
/*
 * 
 */
function 生成後設資料樹(
	string $默文碼, // 尋找詩文路徑用
	string $著述碼,
	string $版文檔碼 ) : void
{
	global $ctt_registry;

	if( !array_key_exists( 
		$著述碼, $ctt_registry ) )
	{
		throw new IllegalWorkIDException( "「${著述碼}」不存在。" );
	}
	
	// retrieve lookup maps
	//$簡稱 = 提取數據結構( 著述碼_簡稱 )[ $著述碼 ];
	$processing_order = 
		提取數據結構(
			METADATA_DIR . 'processing_order' )[ $著述碼 ];
	$部分_函式 = 提取數據結構(
		METADATA_DIR . '部分_函式' )[ $著述碼 ];

	// get the source/target folder
	$ctt_dir = dirname( __DIR__, 5 ) . 
		DIRECTORY_SEPARATOR .
		'CanonicalTextTrees' . DIRECTORY_SEPARATOR;
	$ctt_folder = $ctt_dir . 提取ctt文件夾( $著述碼 ) . 
		DIRECTORY_SEPARATOR .
		METADATA_DIR;
	$ctt_trees_folder = $ctt_folder . TREES_DIR;
	//$ctt_folder = $ctt_folder . $版文檔碼 . DIRECTORY_SEPARATOR;

	$m_tree = array();
	$m_tree[ $著述碼 ] = array( $版文檔碼 => array() );
	
	foreach( $processing_order as $部分 )
	{
		//echo $部分, NL;
		$file = $ctt_folder . 
			$版文檔碼 . DIRECTORY_SEPARATOR . $部分 . '.txt';

		if( file_exists( $file ) )
		{
			$m_tree[ $著述碼 ][ $版文檔碼 ][ $部分 ] = array();
			$contents = file_get_contents( $file );
			$markers = explode( NL, $contents );
			
			foreach( $markers as $marker )
			{
				$marker = trim( $marker );
				
				if( $marker == '' )
				{
					continue;
				}
				
				$map = json_decode( $marker, true );
				//echo "marker:" . $marker, NL;
				//echo "Before scope", NL;
				//print_r( $map );
				
				// 異體字
				if( array_key_exists( 'from', $map ) )
				{
					$from = $map[ 'from' ];
					$to = $map[ 'to' ];
					//echo $from, NL;
					$範圍 = 提取詩文唯一路徑( $默文碼, $from );
					//echo $範圍, NL;
					$m_tree[ $著述碼 ][ $版文檔碼 ][ $部分 ][ $範圍 ]
						= $to;
				}
				else
				{
					$範圍 = $map[ 'scope' ];
					//echo $範圍, NL;
					//echo intval( $範圍 ), NL;
					
					if( $範圍 != '題注' &&
						不是路徑( $範圍 ) && 
						$範圍 != 樹錨名 &&
						intval( $範圍 ) === 0 )
					{
						//echo "should be here", NL;
						$範圍 = 提取詩文唯一路徑( $默文碼, $範圍 );
					}
					//print_r( $map );
					$來源路徑 = $map[ 'src_path' ];
					
					if( $範圍 == '題注' )
					{
						$範圍 = "${默文碼},${範圍}";
					}
					
					if( array_key_exists( 'op', $map ) )
					{
						$函式 = $map[ 'op' ];
					}
					else
					{
						$函式 = $部分_函式[ $部分 ];
					}
					
					if( array_key_exists( 'begin', $map ) )
					{
						$開始 = $map[ 'begin' ];
					}

					$m_tree[ $著述碼 ][ $版文檔碼 ][ $部分 ]
						[ $範圍 ][ $來源路徑 ] = $函式;

					if( $部分 == '引典' )
					{
						$m_tree[ $著述碼 ][ $版文檔碼 ]
							[ $部分 ][ $範圍 ][ $來源路徑 ] =
							$開始;
					}
				}
			}
		}
	}

	$json = json_encode(
		$m_tree,
		JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
	);
	

	file_put_contents(
		$ctt_trees_folder . 
			$版文檔碼 . '.json',
		$json . PHP_EOL );
}
?>