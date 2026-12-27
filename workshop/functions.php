<?php
		function formatDownloads($d){
          return "{$d}k downloads";
        }

        function getCoursesByPopularity($courses,$pop){
          return array_filter($courses, fn($a)=>$a['popularity']==$pop);
        }

        function getTotalWeeks($arr){
            return array_reduce($arr, fn($s, $a)=> $s += $a['downloads']);
        }


	    function formattedName($pods){
	        return array_map(function($p) {
	            $p['display_name'] = "Listen to: " . $p['name'];
	            return $p;
	          }, $pods);
	      } 
?>