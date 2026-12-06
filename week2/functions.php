<?php

function formatDuration($weeks){
  if($weeks==1){
    return "week1 ";
  }
  else{
    return $weeks." week";
  }

}

function getCoursesByLevel($courses,$level){

$filt=array_filter(
    $courses,
    fn($cor)=>$cor["category"]["Level"]=="$level"

);
return $filt;


}

function getCourseSummaries($courses){
  $map=array_map(

    fn($naya)=> $naya["title"]." (" . formatDuration($naya["category"]["Length"]) . ")",
    $courses


  );
  return $map;


}

function getTotalWeeks($courses){
 $redu=array_reduce(

  $courses,
  fn($sum,$new)=> $sum + $new["category"]["Length"],0



);
  return $redu;
}


?>
