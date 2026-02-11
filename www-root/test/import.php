<?php 
	include('PHPExcel/IOFactory.php');
	$path = 'uploads/test.xlsx';									
	$objPHPExcel = PHPExcel_IOFactory::load($path);
	foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
	$worksheetTitle     = $worksheet->getTitle();
	$highestRow         = $worksheet->getHighestRow(); // e.g. 10
	$highestColumn      = $worksheet->getHighestColumn(); // e.g 'F'
	$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
	$nrColumns = ord($highestColumn) - 64;

	for ($row = 1; $row <= $highestRow; ++ $row) {

	echo '<tr>';
	for ($col = 0; $col < $highestColumnIndex; ++ $col) {
		$cell = $worksheet->getCellByColumnAndRow($col, $row);
		$val = $cell->getValue();
		if($row === 1)
		echo '<td style="background:#000; color:#fff;">' . $val . '</td>';
		else
			echo '<td>' . $val . '</td>';
	}
	echo '</tr>';
	}

	}
?>