<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');



if ( ! function_exists('test_method'))

{

    function test_method($var = '')

    {

        return $var;

    }    



    function no_record_found()

    {

      return $no_record = '<div class="col-md-12 col-sm-12 col-xs-12">

                              <div class="no_record_found">

                                <img class="no_results" src="'.ADMIN_ASSETS.'/images/no-record-found.png">

                              </div> 

                            </div>';

    }



    function get_file_icon($ext)

    {

        $images_extensions = array("png","jpg","ai","bmp","gif","ico","jpeg","ps","psd","svg","tif","tiff");

        $videos_extensions = array("mp4","mkv","flv","webm","vob","avi","wmv","svi");

        $audios_extensions = array("mp3","aif","cda","mid","wav","wma","wpl","mpa");

        $compressed_extensions = array("7z","arj","pkg","deb","rar","rpm","tar.gz","z","zip");

        $excel_extensions = array("ods","xlr","xls","xlsx");

        $word_extensions = array("doc","docx","txt","wpd","wks","wps","rtf");

        $pdf_extensions = array("pdf");



        $file_ico = "";



        if(in_array($ext, $images_extensions))

        {

          $file_ico = "fa fa-file-image-o";

        }

        elseif(in_array($ext, $videos_extensions))

        {

          $file_ico = "fa fa-file-video-o";

        }

        elseif(in_array($ext, $audios_extensions))

        {

          $file_ico = "fa fa-file-audio-o";

        }

        elseif(in_array($ext, $compressed_extensions))

        {

          $file_ico = "fa fa-file-archive-o";

        }

        elseif(in_array($ext, $excel_extensions))

        {

          $file_ico = "fa fa-file-excel-o";

        }

        elseif(in_array($ext, $word_extensions))

        {

          $file_ico = "fa fa-file-word-o";

        }

        elseif(in_array($ext, $pdf_extensions))

        {

          $file_ico = "fa fa-file-pdf-o";

        }



        return $file_ico;

    }



    function get_file_type($ext)

    {

        $images_extensions = array("png","jpg","ai","bmp","gif","ico","jpeg","ps","psd","svg","tif","tiff");

        $videos_extensions = array("mp4","mkv","flv","webm","vob","avi","wmv","svi");

        $audios_extensions = array("mp3","aif","cda","mid","wav","wma","wpl","mpa");

        $compressed_extensions = array("7z","arj","pkg","deb","rar","rpm","tar.gz","z","zip");

        $excel_extensions = array("ods","xlr","xls","xlsx");

        $word_extensions = array("doc","docx","txt","wpd","wks","wps","rtf");

        $pdf_extensions = array("pdf");



        $file_type = "";



        if(in_array($ext, $images_extensions))

        {

          $file_type = "image";

        }

        elseif(in_array($ext, $videos_extensions))

        {

          $file_type = "video";

        }

        elseif(in_array($ext, $audios_extensions))

        {

          $file_type = "audio";

        }

        elseif(in_array($ext, $compressed_extensions))

        {

          $file_type = "zip";

        }

        elseif(in_array($ext, $excel_extensions))

        {

          $file_type = "excel";

        }

        elseif(in_array($ext, $word_extensions))

        {

          $file_type = "word";

        }

        elseif(in_array($ext, $pdf_extensions))

        {

          $file_type = "pdf";

        }



        return $file_type;

    }





    function date_difference($date_start='',$date_end='')

    {

         

        $d_start    = new DateTime($date_start); 

        $d_end      = new DateTime($date_end); 

        $diff = $d_start->diff($d_end); 

        // return all data 

        $difference['Year'] = $diff->format('%y'); 

        $difference['Month'] = $diff->format('%m'); 

        $difference['Day'] = $diff->format('%d'); 

        $difference['Hour'] = $diff->format('%h'); 

        $difference['Minuts'] = $diff->format('%i'); 

        $difference['Seconds'] = $diff->format('%s'); 

       

        return $difference;

    }



    function get_search_records($query)

    {

        $ci =& get_instance();

        $ci->db->select("

          ringtunes.*, 

          count(case when ringtune_history.Action = 'Download' then ringtune_history.Action end) as Org_Downloads,

          count(case when ringtune_history.Action = 'View' then ringtune_history.Action end) as Org_Views,

          count(case when ringtune_history.Action = 'Play' then ringtune_history.Action end) as Total_Plays,

          count(case when ringtune_history.Action = 'Like' then ringtune_history.Action end) as Total_Likes,  

          categories.Name as Category_Name

        ");

 

              



        $ci->db->where(array("ringtunes.Deleted"=>0 , "ringtunes.Status"=>1,"categories.Deleted"=>0,"categories.Status"=>1));

        $ci->db->group_start(); 

          if($query != "")

          {

            $orig_query =  $query;  



            $ci->db->or_like('ringtunes.Name', $orig_query); 

            $ci->db->or_like('ringtunes.Name', $orig_query,"both"); 

            // $ci->db->or_like('ringtunes.Name', $orig_query,"left"); 

            // $ci->db->or_like('ringtunes.Name', $orig_query,"right");  

            

          }

        $ci->db->group_end();  

           

        $ci->db->from("ringtunes");

        $ci->db->join("ringtune_history","ringtune_history.Ringtune_Id = ringtunes.Id ","left"); 

        $ci->db->join("categories","categories.Id = ringtunes.Category","left");

        $ci->db->order_by("ringtunes.Id","DESC");

        $ci->db->group_by("ringtunes.Id"); 

        return $ringtones_data =  $ci->db->get();  



    }



} 