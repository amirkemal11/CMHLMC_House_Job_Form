<?php

defined('BASEPATH') OR exit('No direct script access allowed');



class Admin_modal extends CI_Model {



	public $date = null;

    public $just_date = null;

	public $time = null;





	public function __construct() 

	{ 

        parent::__construct(); 

        date_default_timezone_set("Asia/Karachi");

        $this->date = date('Y-m-d H:i:s'); 

        $this->just_date = date('Y-m-d'); 

        $this->time = date('H:i:s');    

    }



    public function get_users()

    {

        $this->db->order_by("id","DESC");

       return $users = $this->db->get_where("system_users",array("deleted"=>0));

    }

    public function get_user_record($id)

    {

        $this->db->where(array("system_users.deleted"=>0,"users.id"=>$id));

        $this->db->select("system_users.*,actors.first_name as Modifier_First_Name,actors.last_Name as Modifier_Last_Name");

        $this->db->from("system_users");

        $this->db->join("system_users as  actors","system_users.modified_by = actors.id","left");

        return $rec = $this->db->get();

        

    }
	public function get_fcps_bds_applicant($id)
	{

       $this->db->where(array("fcps_bds_applicant.deleted"=>0,"fcps_bds_applicant.id"=>$id));

        $this->db->select("fcps_bds_applicant.*");

        $this->db->from("fcps_bds_applicant");

        return $rec = $this->db->get(); 

        // $this->db->select("da.name,
        // da.cnic,
        // da.phone,
        // da.email,
        // daod.*,
        // dh.program,
        // dh.hiring_to");
		// $this->db->join('doctors_hiring as dh','da.hiring_id = dh.id','left');
		// $this->db->join('doctors_aplications_other_data as daod','daod.applicant_id = da.id','left');
		// $this->db->where(array('da.id'=>$id));
		// $this->db->from('doctors_aplications as da');
		// return $rec = $this->db->get();    

    }

    public function get_fcps_bds_records_by_date_range($from_date, $to_date)
    {
        $this->db->where(array("fcps_bds_applicant.deleted" => 0));
        $this->db->where("DATE(fcps_bds_applicant.date_added) >=", $this->db->escape($from_date), false);
        $this->db->where("DATE(fcps_bds_applicant.date_added) <=", $this->db->escape($to_date), false);
        $this->db->select("fcps_bds_applicant.*");
        $this->db->from("fcps_bds_applicant");
        $this->db->order_by("fcps_bds_applicant.date_added", "ASC");
        return $this->db->get();
    }





    public function get_meta_tags()

    {

       $this->db->order_by("Id","DESC");

       return $meta_tags = $this->db->get_where("meta_tags",array("Deleted"=>0));

    }

    public function get_meta_record($id)

    {

        $this->db->where(array("meta_tags.Deleted"=>0,"meta_tags.Id"=>$id));

        $this->db->select("meta_tags.*,users.First_Name as Modifier_First_Name,users.Last_Name as Modifier_Last_Name");

        $this->db->from("meta_tags");

        $this->db->join("users","meta_tags.Modified_By = users.Id","left");

        return $rec = $this->db->get(); 

    }





    public function get_form_categories()

    {

        $this->db->where(array("form_categories.Deleted"=>0 ));

        $this->db->select("form_categories.*,forms.Title as Form_Title, parent_category.Name as Parent_Category_Name");

        $this->db->from("form_categories");

        $this->db->join("form_categories as  parent_category","form_categories.Parent_Category = parent_category.Id","left");

        $this->db->join("forms","form_categories.Form_Id = forms.Id","left");

        return $records = $this->db->get(); 

    } 

    public function get_form_category_record($id)

    {

        $this->db->where(array("form_categories.Deleted"=>0,"form_categories.Id"=>$id));

        $this->db->select("form_categories.*,forms.Title as Form_Title,users.First_Name as Modifier_First_Name,users.Last_Name as Modifier_Last_Name,parent_category.Name as Parent_Category_Name");

        $this->db->from("form_categories");

        $this->db->join("form_categories as parent_category","form_categories.Parent_Category = parent_category.Id","left");

        $this->db->join("forms","form_categories.Form_Id = forms.Id","left");

        $this->db->join("users","form_categories.Modified_By = users.Id","left");

        return $rec = $this->db->get(); 

    }



    public function getStates()

    {

        $this->db->where(array("states.Deleted"=>0 ));

        $this->db->select("states.*,countries.Name as Country");

        $this->db->from("states");

        $this->db->join("countries ","states.Country_Id = countries.Id","left");

        $this->db->limit(10);

        return $records = $this->db->get(); 

    } 

    public function get_state_record($id)

    {

        $this->db->where(array("states.Deleted"=>0,"states.Id"=>$id));

        $this->db->select("states.*,users.First_Name as Modifier_First_Name,users.Last_Name as Modifier_Last_Name,countries.Name as Country");

        $this->db->from("states");

        $this->db->join("countries","states.Country_Id = countries.Id","left");

        $this->db->join("users","states.Modified_By = users.Id","left");

        return $rec = $this->db->get(); 

    }



    public function getCities()

    {

        $this->db->where(array("cities.Deleted"=>0 ));

        $this->db->select("cities.*,countries.Name as Country,states.Name as State");

        $this->db->from("cities"); 

        $this->db->join("states ","states.Id = cities.State_Id","left");

        $this->db->join("countries ","states.Country_Id = countries.Id","left");

        $this->db->group_by("cities.Id");

        $this->db->limit(10);

        return $records = $this->db->get(); 

    } 

    public function get_city_record($id)

    {

        $this->db->where(array("cities.Deleted"=>0,"cities.Id"=>$id));

        $this->db->select("cities.*,users.First_Name as Modifier_First_Name,users.Last_Name as Modifier_Last_Name,countries.Name as Country,states.Name as State");

        $this->db->from("cities");

        $this->db->join("states ","states.Id = cities.State_Id","left");

        $this->db->join("countries ","states.Country_Id = countries.Id","left");

        $this->db->join("users ","users.Id = cities.Modified_By","left");

        $this->db->group_by("cities.Id");

        return $rec = $this->db->get(); 

    }



    public function get_questions()

    {

        $this->db->where(array("questions.Deleted"=>0 ));

        $this->db->select("questions.* ");

        $this->db->from("questions"); 

        return $records = $this->db->get(); 

    }

    public function get_forms_data($id)

    {

        $this->db->where(array("forms.Id"=>$id ));

        $this->db->select("forms.* ");

        $this->db->from("forms");  

        return $records = $this->db->get(); 

    }  

    public function get_question_record($id)

    {

        $this->db->where(array("questions.Deleted"=>0,"questions.Id"=>$id));

        $this->db->select("questions.*,users.First_Name as Modifier_First_Name,users.Last_Name as Modifier_Last_Name ");

        $this->db->from("questions"); 

        $this->db->join("users","questions.Modified_By = users.Id","left");

        return $rec = $this->db->get(); 

    }



    public function get_forms()

    {

        $this->db->where(array("forms.Deleted"=>0 ));

        $this->db->select("forms.* ");

        $this->db->from("forms"); 

        return $records = $this->db->get(); 

    } 

    public function get_form_record($id)

    {

        $this->db->where(array("forms.Deleted"=>0,"forms.Id"=>$id));

        $this->db->select("forms.*,users.First_Name as Modifier_First_Name,users.Last_Name as Modifier_Last_Name ");

        $this->db->from("forms"); 

        $this->db->join("users","forms.Modified_By = users.Id","left");

        return $rec = $this->db->get(); 

    }



    public function get_designations()

    {

        $this->db->where(array("designations.Deleted"=>0 ));

        $this->db->select("designations.* ");

        $this->db->from("designations"); 

        return $records = $this->db->get(); 

    } 

    public function get_designation_record($id)

    {

        $this->db->where(array("designations.Deleted"=>0,"designations.Id"=>$id));

        $this->db->select("designations.*,users.First_Name as Modifier_First_Name,users.Last_Name as Modifier_Last_Name ");

        $this->db->from("designations"); 

        $this->db->join("users","designations.Modified_By = users.Id","left");

        return $rec = $this->db->get(); 

    }



    public function get_education_levels()

    {

        $this->db->where(array("education_levels.Deleted"=>0 ));

        $this->db->select("education_levels.* ");

        $this->db->from("education_levels"); 

        return $records = $this->db->get(); 

    } 

    public function get_education_level_record($id)

    {

        $this->db->where(array("education_levels.Deleted"=>0,"education_levels.Id"=>$id));

        $this->db->select("education_levels.*,users.First_Name as Modifier_First_Name,users.Last_Name as Modifier_Last_Name ");

        $this->db->from("education_levels"); 

        $this->db->join("users","education_levels.Modified_By = users.Id","left");

        return $rec = $this->db->get(); 

    }





    public function get_tags()

    {

        $this->db->where(array("tags.Deleted"=>0 ));

        $this->db->select("tags.* ");

        $this->db->from("tags"); 

        return $records = $this->db->get(); 

    } 

    public function get_tag_record($id)

    {

        $this->db->where(array("tags.Deleted"=>0,"tags.Id"=>$id));

        $this->db->select("tags.*,users.First_Name as Modifier_First_Name,users.Last_Name as Modifier_Last_Name ");

        $this->db->from("tags"); 

        $this->db->join("users","tags.Modified_By = users.Id","left");

        return $rec = $this->db->get(); 

    }



    public function get_job_types()

    {

        $this->db->where(array("job_types.Deleted"=>0 ));

        $this->db->select("job_types.* ");

        $this->db->from("job_types"); 

        return $records = $this->db->get(); 

    } 

    public function get_job_type_record($id)

    {

        $this->db->where(array("job_types.Deleted"=>0,"job_types.Id"=>$id));

        $this->db->select("job_types.*,users.First_Name as Modifier_First_Name,users.Last_Name as Modifier_Last_Name ");

        $this->db->from("job_types"); 

        $this->db->join("users","job_types.Modified_By = users.Id","left");

        return $rec = $this->db->get(); 

    }



    public function get_employment_types()

    {

        $this->db->where(array("employment_types.Deleted"=>0 ));

        $this->db->select("employment_types.* ");

        $this->db->from("employment_types"); 

        return $records = $this->db->get(); 

    } 

    public function get_employment_type_record($id)

    {

        $this->db->where(array("employment_types.Deleted"=>0,"employment_types.Id"=>$id));

        $this->db->select("employment_types.*,users.First_Name as Modifier_First_Name,users.Last_Name as Modifier_Last_Name ");

        $this->db->from("employment_types"); 

        $this->db->join("users","employment_types.Modified_By = users.Id","left");

        return $rec = $this->db->get(); 

    }





    public function get_departments()

    {

        $this->db->where(array("departments.Deleted"=>0 ));

        $this->db->select("departments.* ");

        $this->db->from("departments"); 

        return $records = $this->db->get(); 

    } 

    public function get_department_record($id)

    {

        $this->db->where(array("departments.Deleted"=>0,"departments.Id"=>$id));

        $this->db->select("departments.*,users.First_Name as Modifier_First_Name,users.Last_Name as Modifier_Last_Name ");

        $this->db->from("departments"); 

        $this->db->join("users","departments.Modified_By = users.Id","left");

        return $rec = $this->db->get(); 

    }



     public function get_countries()

    {

        $this->db->where(array("countries.Deleted"=>0 ));

        $this->db->select("countries.* ");

        $this->db->from("countries"); 

        return $records = $this->db->get(); 

    } 

    public function get_country_record($id)

    {

        $this->db->where(array("countries.Deleted"=>0,"countries.Id"=>$id));

        $this->db->select("countries.*,users.First_Name as Modifier_First_Name,users.Last_Name as Modifier_Last_Name ");

        $this->db->from("countries"); 

        $this->db->join("users","countries.Modified_By = users.Id","left");

        return $rec = $this->db->get(); 

    }



     public function get_org_types()

    {

        $this->db->where(array("organization_types.Deleted"=>0 ));

        $this->db->select("organization_types.* ");

        $this->db->from("organization_types"); 

        return $records = $this->db->get(); 

    } 

    public function get_org_type_record($id)

    {

        $this->db->where(array("organization_types.Deleted"=>0,"organization_types.Id"=>$id));

        $this->db->select("organization_types.*,users.First_Name as Modifier_First_Name,users.Last_Name as Modifier_Last_Name ");

        $this->db->from("organization_types"); 

        $this->db->join("users","organization_types.Modified_By = users.Id","left");

        return $rec = $this->db->get(); 

    }



    public function get_industries()

    {

        $this->db->where(array("industries.Deleted"=>0 ));

        $this->db->select("industries.* ");

        $this->db->from("industries"); 

        $this->db->order_by("Id","DESC");

        return $records = $this->db->get(); 

    } 

    public function get_industry_record($id)

    {

        $this->db->where(array("industries.Deleted"=>0,"industries.Id"=>$id));

        $this->db->select("industries.*,users.First_Name as Modifier_First_Name,users.Last_Name as Modifier_Last_Name ");

        $this->db->from("industries"); 

        $this->db->join("users","industries.Modified_By = users.Id","left");

        return $rec = $this->db->get(); 

    }



    public function get_jobs_records()

    {

        $this->db->where(array("jobs.Deleted"=>0 ));

        $this->db->select("jobs.Id, jobs.Title,jobs.Status,organizations.Name as Organization_Name, departments.Name as Department_Name ");

        $this->db->from("jobs"); 

        $this->db->join("organizations","organizations.Id = jobs.Organization","left");

        $this->db->join("departments","departments.Id = jobs.Department","left");

        $this->db->order_by("Id","DESC");

        return $records = $this->db->get(); 

        //echo $this->db->last_query();

    } 

    public function get_job_record($id)

    {

        $this->db->where(array("jobs.Deleted"=>0,"jobs.Id"=>$id));

        $this->db->select("jobs.*,

                            users.First_Name as Modifier_First_Name,

                            users.Last_Name as Modifier_Last_Name ,

                            organizations.Name as Organization_Name,

                            departments.Name as Department_Name,

                            job_types.Name as Job_Type_Name,

                            employment_types.Name as Employment_Type_Name,

                            education_levels.Name as Education_Level_Name,

                            test_vendors.Name as Test_Vendor_Name,

                            designations.Name as Designation_Name,

                            categories.Name as Category_Name,

                            industries.Name as Industry_Name,

                        ");

        $this->db->from("jobs"); 

        $this->db->join("organizations","organizations.Id = jobs.Organization","left");

        $this->db->join("departments","departments.Id = jobs.Department","left");

        $this->db->join("job_types","job_types.Id = jobs.Job_Type","left");

        $this->db->join("employment_types","employment_types.Id = jobs.Employment_Type","left");

        $this->db->join("education_levels","education_levels.Id = jobs.Education_Level","left");

        $this->db->join("test_vendors","test_vendors.Id = jobs.Test_Vendor","left");

        $this->db->join("designations","designations.Id = jobs.Designation","left");

        $this->db->join("categories","categories.Id = jobs.Category","left");

        $this->db->join("industries","industries.Id = jobs.Industry","left"); 

        $this->db->join("users","jobs.Modified_By = users.Id","left");

        return $rec = $this->db->get(); 

    }



    public function get_jobs($data)

    {

         

        $page = $data['page'];

        $per_page = $data['per_page'];  



        foreach ($data['filter_data'] as $key => $value) 

        {

            if(isset($data['filter_data'][$key+1]))

            {

                if($value['name'] == $data['filter_data'][$key+1]['name'])

                {

                    $i = 0;

                    foreach ($data['filter_data'] as $index => $content) 

                    {

                        if($value['name'] == $content['name'])

                        {

                            $filter_data[$content['name']][$i] = $content['value'];

                            $i = $i + 1;

                        } 

                    }

                }

                elseif(!isset($filter_data[$value['name']]))

                {

                    $filter_data[$value['name']] = $value['value'];

                }



            } 

            elseif(!isset($filter_data[$value['name']]))

            {

                $filter_data[$value['name']] = $value['value'];

            }

            

        }

        

        // echo "<pre>";

        // print_r($filter_data);

        // echo "</pre>";   



        $offset = ($page - 1) * $per_page;

        $limit =  $per_page;





        $this->db->select('

                            jobs.Id,

                            jobs.Title, 

                            jobs.Status, 

                            organizations.Name as Organization_Name, 

                            departments.Name as Department_Name, 

                            users.First_Name,

                            users.Last_Name,

                        ')

          ->from('jobs')  

         

          ->join("organizations","organizations.Id = jobs.Organization","left") 

          ->join("departments","departments.Id = jobs.Department","left") 

          ->join("users","jobs.Modified_By = users.Id","left");

          



          $where["jobs.Deleted"] = 0;



             

          if(isset($filter_data['Text']) && $filter_data['Text'] != "")

          {

            $like_query = $this->db->group_start()

                    ->or_like(

                          array(

                                              "jobs.Title"=> $filter_data["Text"], 

                                              "jobs.Description"=> $filter_data["Text"], 

                                              "jobs.Requirement"=> $filter_data["Text"],  

                                              "jobs.Benifits"=> $filter_data["Text"],  

                                              "jobs.Other_Details"=> $filter_data["Text"],  

                                           ), "both"

                        );



            $this->db->group_end();           

          }  



          if(isset($filter_data['Country']) && $filter_data['Country'] != "" && $filter_data['Country'] != "0")

          {

            $where["job_locations.Country"] = $filter_data['Country'];

          }



          if(isset($filter_data['State']) && $filter_data['State'] != "" && $filter_data['State'] != "0")

          {

            $where["job_locations.State"] = $filter_data['State'];

          }



           if(isset($filter_data['City']) && $filter_data['City'] != "" && $filter_data['City'] != "0")

          {

            $where["job_locations.City"] = $filter_data['City'];

          }



           

       

          $this->db->where($where);   

          $this->db->group_by("jobs.Id");

          $total_records = $this->db->get()->num_rows();

          // echo $this->db->last_query();

          // die();



           $this->db->select('

                                jobs.Id,

                                jobs.Title, 

                                jobs.Status, 

                                organizations.Name as Organization_Name, 

                                departments.Name as Department_Name, 

                                users.First_Name,

                                users.Last_Name,

                        ')

          ->from('jobs')  

         

          ->join("organizations","organizations.Id = jobs.Organization","left") 

          ->join("departments","departments.Id = jobs.Department","left") 

          ->join("users","jobs.Modified_By = users.Id","left");

          



          $where["jobs.Deleted"] = 0;



             

          if(isset($filter_data['Text']) && $filter_data['Text'] != "")

          {

            $like_query = $this->db->group_start()

                    ->or_like(

                          array(

                                              "jobs.Title"=> $filter_data["Text"], 

                                              "jobs.Description"=> $filter_data["Text"], 

                                              "jobs.Requirement"=> $filter_data["Text"],  

                                              "jobs.Benifits"=> $filter_data["Text"],  

                                              "jobs.Other_Details"=> $filter_data["Text"],  

                                           ), "both"

                        );



            $this->db->group_end();           

          }  



          if(isset($filter_data['Country']) && $filter_data['Country'] != "" && $filter_data['Country'] != "0")

          {

            $where["job_locations.Country"] = $filter_data['Country'];

          }



          if(isset($filter_data['State']) && $filter_data['State'] != "" && $filter_data['State'] != "0")

          {

            $where["job_locations.State"] = $filter_data['State'];

          }



           if(isset($filter_data['City']) && $filter_data['City'] != "" && $filter_data['City'] != "0")

          {

            $where["job_locations.City"] = $filter_data['City'];

          }

       



      if($total_records > 10)

      {

        $this->db->limit($limit,$offset); 

      }



      $this->db->where($where);

      $this->db->group_by("jobs.Id");

      $result = $this->db->get();

      //echo $this->db->last_query();

      //die();

      $rows =  $result->result();

             

        $response['result'] = $rows;

        $response['total_records'] = $total_records;



        return  $response;

    }



     public function get_industry_fields()

    {

        $this->db->where(array("industry_fields.Deleted"=>0 ));

        $this->db->select("industry_fields.*, industries.Name as Industry_Name");

        $this->db->from("industry_fields"); 

        $this->db->join("industries","industries.Id = industry_fields.Industry_Id","left");

        $this->db->order_by("Name","ASC");

        return $records = $this->db->get(); 

    } 

    public function get_industry_field_record($id)

    {

        $this->db->where(array("industry_fields.Deleted"=>0,"industry_fields.Id"=>$id));

        $this->db->select("industry_fields.*,users.First_Name as Modifier_First_Name,users.Last_Name as Modifier_Last_Name, industries.Name as Industry_Name ");

        $this->db->from("industry_fields"); 

        $this->db->join("industries","industries.Id = industry_fields.Industry_Id","left");

        $this->db->join("users","industries.Modified_By = users.Id","left");

        return $rec = $this->db->get(); 

    }



     public function get_organizations()

    {

        $this->db->where(array("organizations.Deleted"=>0 ));

        $this->db->select("organizations.*, organization_types.Name as Org_Type");

        $this->db->from("organizations"); 

        $this->db->join("organization_types","organizations.Organization_Type = organization_types.Id","left");

        $this->db->order_by("Name","ASC");

        return $records = $this->db->get(); 

    } 

    public function get_organization_record($id)

    {

        $this->db->where(array("organizations.Deleted"=>0,"organizations.Id"=>$id));

        $this->db->select("organizations.*,industries.Name as Industry_Name,users.First_Name as Modifier_First_Name,users.Last_Name as Modifier_Last_Name, organization_types.Name as Org_Type ");

        $this->db->from("organizations"); 

        $this->db->join("organization_types","organization_types.Id = organizations.Organization_Type","left");

        $this->db->join("industries","industries.Id = organizations.Industry","left");

        $this->db->join("users","organizations.Modified_By = users.Id","left");

        return $rec = $this->db->get(); 

    } 



    public function get_newspapers()

    {

        $this->db->where(array("newspapers.Deleted"=>0 ));

        $this->db->select("newspapers.* ");

        $this->db->from("newspapers"); 

        return $records = $this->db->get(); 

    } 

    public function get_newspaper_record($id)

    {

        $this->db->where(array("newspapers.Deleted"=>0,"newspapers.Id"=>$id));

        $this->db->select("newspapers.*,users.First_Name as Modifier_First_Name,users.Last_Name as Modifier_Last_Name ");

        $this->db->from("newspapers"); 

        $this->db->join("users","newspapers.Modified_By = users.Id","left");

        return $rec = $this->db->get(); 

    }



    public function get_test_vendors()

    {

        $this->db->where(array("test_vendors.Deleted"=>0 ));

        $this->db->select("test_vendors.* ");

        $this->db->from("test_vendors"); 

        return $records = $this->db->get(); 

    } 

    public function get_test_vendor_record($id)

    {

        $this->db->where(array("test_vendors.Deleted"=>0,"test_vendors.Id"=>$id));

        $this->db->select("test_vendors.*,users.First_Name as Modifier_First_Name,users.Last_Name as Modifier_Last_Name ");

        $this->db->from("test_vendors"); 

        $this->db->join("users","test_vendors.Modified_By = users.Id","left");

        return $rec = $this->db->get(); 

    }



    public function get_pages()

    {

        $this->db->where(array("web_pages.Deleted"=>0 ));

        $this->db->select("web_pages.*,parent_page.Name as Parent_Page_Name");

        $this->db->from("web_pages");

        $this->db->join("web_pages as  parent_page","web_pages.Parent_Page = parent_page.Id","left");

        return $records = $this->db->get(); 

    } 

    public function get_page_record($id)

    {

        $this->db->where(array("web_pages.Deleted"=>0,"web_pages.Id"=>$id));

        $this->db->select("web_pages.*,users.First_Name as Modifier_First_Name,users.Last_Name as Modifier_Last_Name,parent_page.Name as Parent_Page_Name");

        $this->db->from("web_pages");

        $this->db->join("web_pages as parent_page","web_pages.Parent_Page = parent_page.Id","left");

        $this->db->join("users","web_pages.Modified_By = users.Id","left");

        return $rec = $this->db->get(); 

    }







    public function get_page_sections()

    {

        $this->db->where(array("page_sections.Deleted"=>0 ));

        $this->db->select("page_sections.*,web_pages.Name as Page_Name");

        $this->db->from("page_sections");

        $this->db->join("web_pages","page_sections.Page_Id = web_pages.Id","left");

        return $records = $this->db->get(); 

    } 

    public function get_page_section_record($id)

    {

        $this->db->where(array("page_sections.Deleted"=>0,"page_sections.Id"=>$id));

        $this->db->select("page_sections.*,users.First_Name as Modifier_First_Name,users.Last_Name as Modifier_Last_Name,web_pages.Name as Page_Name");

        $this->db->from("page_sections");

        $this->db->join("web_pages","page_sections.Page_Id = web_pages.Id","left");

        $this->db->join("users","page_sections.Modified_By = users.Id","left");

        return $rec = $this->db->get(); 

    }





    public function get_pages_data()

    {

        $this->db->where(array("pages_data.Deleted"=>0 ));

        $this->db->select("pages_data.*,web_pages.Name as Page_Name,page_sections.Name as Section_Name");

        $this->db->from("pages_data");

        $this->db->join("web_pages","pages_data.Page_Id = web_pages.Id","left");

        $this->db->join("page_sections","pages_data.Section_Id = page_sections.Id","left");

        return $records = $this->db->get(); 

    } 

    public function get_pages_data_record($id)

    {

        $this->db->where(array("pages_data.Deleted"=>0,"page_sections.Id"=>$id ));

        $this->db->select("pages_data.*,web_pages.Name as Page_Name,page_sections.Name as Section_Name,users.First_Name as Modifier_First_Name,users.Last_Name as Modifier_Last_Name");

        $this->db->from("pages_data");

        $this->db->join("web_pages","pages_data.Page_Id = web_pages.Id","left");

        $this->db->join("page_sections","pages_data.Section_Id = page_sections.Id","left");

        $this->db->join("users","page_sections.Modified_By = users.Id","left"); 

        return $rec = $this->db->get(); 

    }





    public function get_ringtunes()

    {   



        $this->db->where(array("ringtunes.Deleted"=>0 )); 



        $this->db->select("ringtunes.*,sub_category.Name as Sub_Category_Name,categories.Name as Category_Name");

        $this->db->from("ringtunes");

        $this->db->join("categories as  sub_category","ringtunes.Sub_Category = sub_category.Id","left");

        $this->db->join("categories","ringtunes.Category = categories.Id","left");

        $this->db->order_by("ringtunes.Id","DESC");

        $this->db->group_by("ringtunes.Id");

        $this->db->limit(10);

        return $records = $this->db->get();  

        

         

        

    } 

    public function get_ringtune_record($id)

    {

        $this->db->where(array("ringtunes.Deleted"=>0,"ringtunes.Id"=>$id )); 



        $this->db->select("ringtunes.*,sub_category.Name as Sub_Category_Name,categories.Name as Category_Name, COUNT(downloads.Id) as Orig_Downloads, COUNT(views.Id) as Orig_Views, COUNT(impressions.Id) as Orig_Impressions,users.First_Name,users.Last_Name");

        $this->db->from("ringtunes");

        $this->db->join("ringtune_history as  downloads","ringtunes.Id = downloads.Ringtune_Id AND downloads.Action = 'Download'","left");

        $this->db->join("ringtune_history as  views","ringtunes.Id = views.Ringtune_Id AND views.Action = 'View'","left");

        $this->db->join("ringtune_history as  impressions","ringtunes.Id = impressions.Ringtune_Id AND impressions.Action = 'Impression'","left");  

        $this->db->join("categories as  sub_category","ringtunes.Sub_Category = sub_category.Id","left");

        $this->db->join("categories","ringtunes.Category = categories.Id","left");

        $this->db->join("users","ringtunes.Modified_By = users.Id","left");

        $this->db->order_by("ringtunes.Id","DESC");

        $this->db->group_by("ringtunes.Id");

        return $records = $this->db->get();

        

    }





    public function delete_record($table,$id)

    {

       return $this->db->update($table,array("Deleted"=>1),array("Id"=>$id)); 

    }

    public function delete_application($id)

    {

       return $this->db->update("fcps_bds_applicant",array("deleted"=>1),array("id"=>$id)); 

    }



    public function total_users()

    {

        return $this->db->get_where("fcps_bds_applicant",array("deleted"=>0,"YEAR(date_added)"=>date("Y")))->num_rows();

    }



    public function total_views()

    {

        return 0; //$this->db->get_where("ringtune_history",array("Deleted"=>0,"Action"=>"View"))->num_rows();

    }



    public function total_impressions()

    {

        return 0; //$this->db->get_where("ringtune_history",array("Deleted"=>0,"Action"=>"Impression"))->num_rows();

    }



     public function total_downloads()

    {

        return 0; //$this->db->get_where("ringtune_history",array("Deleted"=>0,"Action"=>"Download"))->num_rows();

    }

 



    public function get_states($data=array()) 
    { 
        $page = $data['page']; 
        $per_page = $data['per_page'];   

        foreach ($data['filter_data'] as $key => $value) 

        {

            if(isset($data['filter_data'][$key+1]))

            {

                if($value['name'] == $data['filter_data'][$key+1]['name'])

                {

                    $i = 0;

                    foreach ($data['filter_data'] as $index => $content) 

                    {

                        if($value['name'] == $content['name'])

                        {

                            $filter_data[$content['name']][$i] = $content['value'];

                            $i = $i + 1;

                        } 

                    }

                }

                elseif(!isset($filter_data[$value['name']]))

                {

                    $filter_data[$value['name']] = $value['value'];

                }



            } 

            elseif(!isset($filter_data[$value['name']]))

            {

                $filter_data[$value['name']] = $value['value'];

            }

            

        }

        

        // echo "<pre>";

        // print_r($filter_data);

        // echo "</pre>";   



        $offset = ($page - 1) * $per_page;

        $limit =  $per_page;





        $this->db->select('

                            states.*,

                            countries.Name as Country, 

                            users.First_Name,

                            users.Last_Name,

                        ')

          ->from('states') 



         

          ->join("countries","countries.Id = states.Country_Id","left") 

          ->join("users","states.Modified_By = users.Id","left");

          



          $where["states.Deleted"] = 0;



             

          if(isset($filter_data['Text']) && $filter_data['Text'] != "")

          {

            $like_query = $this->db->group_start()

                    ->or_like(

                          array(

                                              "states.Name"=> $filter_data["Text"], 

                                              "countries.Name"=> $filter_data["Text"],  

                                           ), "both"

                        );



            $this->db->group_end();           

          }  



          if(isset($filter_data['Country']) && $filter_data['Country'] != "" && $filter_data['Country'] != "0")

          {

            $where["states.Country_Id"] = $filter_data['Country'];

          }



           

       

      $this->db->where($where);   

      $this->db->group_by("states.Id");

      $total_records = $this->db->get()->num_rows();

      // echo $this->db->last_query();

      // die();



       $this->db->select('

                        states.*,

                        countries.Name as Country, 

                        users.First_Name,

                        users.Last_Name,

                    ')

      ->from('states') 



     

      ->join("countries","countries.Id = states.Country_Id","left") 

      ->join("users","states.Modified_By = users.Id","left");

      



      $where["states.Deleted"] = 0;



         

      if(isset($filter_data['Text']) && $filter_data['Text'] != "")

      {

        $like_query = $this->db->group_start()

                ->or_like(

                      array(

                                          "states.Name"=> $filter_data["Text"], 

                                          "countries.Name"=> $filter_data["Text"],  

                                       ), "both"

                    );



        $this->db->group_end();           

      }  



      if(isset($filter_data['Country_Id']) && $filter_data['Country_Id'] != "" && $filter_data['Country_Id'] != "0")

      {

        $where["states.Country_Id"] = $filter_data['Country_Id']; 

      } 

       



      if($total_records > 10)

      {

        $this->db->limit($limit,$offset); 

      }



      $this->db->where($where);

      $this->db->group_by("states.Id");

      $result = $this->db->get();

      //echo $this->db->last_query();

      //die();

      $rows =  $result->result();

             

        $response['result'] = $rows;

        $response['total_records'] = $total_records;



        return  $response;





    }



    public function get_cities($data=array()) 
    {

        $page = $data['page'];

        $per_page = $data['per_page'];  



        foreach ($data['filter_data'] as $key => $value) 

        {

            if(isset($data['filter_data'][$key+1]))

            {

                if($value['name'] == $data['filter_data'][$key+1]['name'])

                {

                    $i = 0;

                    foreach ($data['filter_data'] as $index => $content) 

                    {

                        if($value['name'] == $content['name'])

                        {

                            $filter_data[$content['name']][$i] = $content['value'];

                            $i = $i + 1;

                        } 

                    }

                }

                elseif(!isset($filter_data[$value['name']]))

                {

                    $filter_data[$value['name']] = $value['value'];

                }



            } 

            elseif(!isset($filter_data[$value['name']]))

            {

                $filter_data[$value['name']] = $value['value'];

            }

            

        }

        

        // echo "<pre>";

        // print_r($filter_data);

        // echo "</pre>";   



        $offset = ($page - 1) * $per_page;

        $limit =  $per_page;





        $this->db->select('

                            cities.*,

                            countries.Name as Country, 

                            states.Name as State, 

                            users.First_Name,

                            users.Last_Name,

                        ')

          ->from('cities')  

         

          ->join("states","states.Id = cities.State_Id","left") 

          ->join("countries","countries.Id = states.Country_Id","left") 

          ->join("users","states.Modified_By = users.Id","left");

          



          $where["cities.Deleted"] = 0;



             

          if(isset($filter_data['Text']) && $filter_data['Text'] != "")

          {

            $like_query = $this->db->group_start()

                    ->or_like(

                          array(

                                              "cities.Name"=> $filter_data["Text"], 

                                              "states.Name"=> $filter_data["Text"], 

                                              "countries.Name"=> $filter_data["Text"],  

                                           ), "both"

                        );



            $this->db->group_end();           

          }  



          if(isset($filter_data['Country']) && $filter_data['Country'] != "" && $filter_data['Country'] != "0")

          {

            $where["states.Country_Id"] = $filter_data['Country'];

          }



          if(isset($filter_data['State']) && $filter_data['State'] != "" && $filter_data['State'] != "0")

          {

            $where["cities.State_Id"] = $filter_data['State'];

          }



           

       

      $this->db->where($where);   

      $this->db->group_by("cities.Id");

      $total_records = $this->db->get()->num_rows();

      // echo $this->db->last_query();

      // die();



       $this->db->select('

                        cities.*,

                        countries.Name as Country, 

                        states.Name as State, 

                        users.First_Name,

                        users.Last_Name,

                    ')

      ->from('cities')  

     

      ->join("states","states.Id = cities.State_Id","left") 

      ->join("countries","countries.Id = states.Country_Id","left") 

      ->join("users","states.Modified_By = users.Id","left");

      



      $where["cities.Deleted"] = 0;



         

      if(isset($filter_data['Text']) && $filter_data['Text'] != "")

      {

        $like_query = $this->db->group_start()

                ->or_like(

                      array(

                                          "cities.Name"=> $filter_data["Text"], 

                                          "states.Name"=> $filter_data["Text"], 

                                          "countries.Name"=> $filter_data["Text"],  

                                       ), "both"

                    );



        $this->db->group_end();           

      }  



      if(isset($filter_data['Country']) && $filter_data['Country'] != "" && $filter_data['Country'] != "0")

      {

        $where["states.Country_Id"] = $filter_data['Country'];

      }



      if(isset($filter_data['State']) && $filter_data['State'] != "" && $filter_data['State'] != "0")

      {

        $where["cities.State_Id"] = $filter_data['State'];

      } 

       



      if($total_records > 10)

      {

        $this->db->limit($limit,$offset); 

      }



        $this->db->where($where);

        $this->db->group_by("cities.Id");

        $result = $this->db->get(); 

        $rows =  $result->result(); 
        $response['result'] = $rows;

        $response['total_records'] = $total_records; 

        return  $response;  
    }

    public function get_faculty_submitted_forms($form){ 

        $this->db->select("
                            forms.Title,   
                            submitted_forms.Date_Added,
                            submitted_forms.Id,  
                            submitted_forms.Form_Id,  
                            submitted_forms.Submitted_By_Id,  
                            forms_fields_data.Value as Faculty,
                            ffdb.Value as HOD,
                            employees_table.Name as Submitted_By_Name,
                            employees_table.Department 
                           ");
        $this->db->where_in("form_fields.Label",array("Course Instructor","Name of Employee")); 

        $where['submitted_forms.Submitted_By'] = 'Faculty';
        if($form != "All")
        $where['submitted_forms.Form_Id'] = $form;
        $this->db->where($where);
       

        $this->db->from("submitted_forms");
        $this->db->join("employees_table","employees_table.Id = submitted_forms.Submitted_By_Id","left");
        $this->db->join("forms","forms.Id = submitted_forms.Form_Id","left");
        $this->db->join("form_fields","form_fields.Form_Id = submitted_forms.Form_Id AND form_fields.Label IN ('Course Instructor','Name of Employee' )","left");
        $this->db->join("form_fields as b","b.Form_Id = submitted_forms.Form_Id AND b.Label IN ('HOD' )","left");
        $this->db->join("forms_fields_data",
                        "forms_fields_data.Form_Id = submitted_forms.Form_Id 
                            AND forms_fields_data.Field = form_fields.Id 
                            AND forms_fields_data.Submitted_Id = submitted_forms.Id"
                        ,"left"); 
        $this->db->join("forms_fields_data as ffdb",
                        "ffdb.Form_Id = submitted_forms.Form_Id 
                            AND ffdb.Field = b.Id 
                            AND ffdb.Submitted_Id = submitted_forms.Id"
                        ,"left"); 
        // $this->db->get();
        return $forms = $this->db->get();
        // echo "<pre>";
        // print_r($this->db->last_query());
        // die();
    }

    public function get_employee_submitted_forms($form){ 

        $this->db->select("
                            forms.Title,   
                            submitted_forms.Date_Added,
                            submitted_forms.Id,  
                            submitted_forms.Form_Id,  
                            submitted_forms.Submitted_By_Id,  
                            forms_fields_data.Value as Department,
                            ffdb.Value as HOD,
                            ffdc.Value as Name,
                            ffdd.Value as Designation,
                            employees_table.Name as Submitted_By_Name,
                            employees_table.Department 
                           "); 
        $where['submitted_forms.Submitted_By'] = 'Faculty';
        $where['employees_table.Emp_Cat'] = 'S';
        if($form != "All")
        $where['submitted_forms.Form_Id'] = $form;

        $this->db->where_in("form_fields.Label",array("Department")); 
        $this->db->where($where);
       

        $this->db->from("submitted_forms");
        $this->db->join("employees_table","employees_table.Id = submitted_forms.Submitted_By_Id","left");
        $this->db->join("forms","forms.Id = submitted_forms.Form_Id","left");
        $this->db->join("form_fields","form_fields.Form_Id = submitted_forms.Form_Id AND form_fields.Label IN ('Department' )","left");
        $this->db->join("form_fields as b","b.Form_Id = submitted_forms.Form_Id AND b.Label IN ('HOD' )","left");
        $this->db->join("form_fields as c","c.Form_Id = submitted_forms.Form_Id AND c.Label IN ('Name' )","left");
        $this->db->join("form_fields as d","d.Form_Id = submitted_forms.Form_Id AND d.Label IN ('Designation' )","left");
        $this->db->join("forms_fields_data",
                        "forms_fields_data.Form_Id = submitted_forms.Form_Id 
                            AND forms_fields_data.Field = form_fields.Id 
                            AND forms_fields_data.Submitted_Id = submitted_forms.Id"
                        ,"left"); 
        $this->db->join("forms_fields_data as ffdb",
                        "ffdb.Form_Id = submitted_forms.Form_Id 
                            AND ffdb.Field = b.Id 
                            AND ffdb.Submitted_Id = submitted_forms.Id"
                        ,"left"); 
        $this->db->join("forms_fields_data as ffdc",
                        "ffdc.Form_Id = submitted_forms.Form_Id 
                            AND ffdc.Field = c.Id 
                            AND ffdc.Submitted_Id = submitted_forms.Id"
                        ,"left");
        $this->db->join("forms_fields_data as ffdd",
                        "ffdd.Form_Id = submitted_forms.Form_Id 
                            AND ffdd.Field = d.Id 
                            AND ffdd.Submitted_Id = submitted_forms.Id"
                        ,"left");
         
        return $forms = $this->db->get(); 
        // echo "<pre>";
        // print_r($this->db->last_query());
        // die();
    }

    public function get_student_submitted_forms($form){ 

        $this->db->select("
                            forms.Title,   
                            submitted_forms.Date_Added,
                            submitted_forms.Id,  
                            submitted_forms.Form_Id,  
                            submitted_forms.Submitted_By_Id,  
                            forms_fields_data.Value as Program, 
                            students.Name as Submitted_By_Name 
                           "); 
        $where['submitted_forms.Submitted_By'] = 'Student';
        if($form != "All")
        $where['submitted_forms.Form_Id'] = $form;

        $this->db->where_in("form_fields.Label",array("Program")); 
        $this->db->where($where);
       

        $this->db->from("submitted_forms");
        $this->db->join("students","students.Id = submitted_forms.Submitted_By_Id","left");
        $this->db->join("forms","forms.Id = submitted_forms.Form_Id","left");
        $this->db->join("form_fields","form_fields.Form_Id = submitted_forms.Form_Id AND form_fields.Label IN ('Program' )","left");
         
        $this->db->join("forms_fields_data",
                        "forms_fields_data.Form_Id = submitted_forms.Form_Id 
                            AND forms_fields_data.Field = form_fields.Id 
                            AND forms_fields_data.Submitted_Id = submitted_forms.Id"
                        ,"left");  
         
        return $forms = $this->db->get(); 
        //   echo "<pre>";
        // print_r($this->db->last_query());
        // die();
    }

    public function get_fcps_bds_records_this_year()
    {
        $this->db->where(array("fcps_bds_applicant.deleted" => 0));
        $this->db->like('fcps_bds_applicant.date_added', '2025-11', 'after');
        $this->db->select("fcps_bds_applicant.*");
        $this->db->from("fcps_bds_applicant");
        return $rec = $this->db->get();
    }
	
	public function get_fcps_bds_records()
    {
        $this->db->where(array("fcps_bds_applicant.deleted" => 0));
        $this->db->select("fcps_bds_applicant.*");
        $this->db->from("fcps_bds_applicant");
        $this->db->where(array('fcps_bds_applicant.date_added >='=>'2026-05-01'));			
		//$this->db->group_by("specialty,email");
        return $rec = $this->db->get();
        //print_r($this->db->last_query());
        //die();,"YEAR(date_added)"=>date("Y")
        // $this->db->select("da.*,daod.is_pass,daod.cv,,daod.passing_code,daod.total_marks,daod.specialty,dh.program,dh.hiring_to");
		// $this->db->join('doctors_hiring as dh','da.hiring_id = dh.id','left');
		// $this->db->join('doctors_aplications_other_data as daod','daod.applicant_id = da.id','left');
		// $this->db->where(array('da.hiring_id'=>4));
		// $this->db->from('doctors_aplications as da');
		// return $rec = $this->db->get();
    }
	
	public function get_fcps_bds_record($id)
    { 
        $this->db->where(array("fcps_bds_applicant.deleted" => 0, "fcps_bds_applicant.id" => $id));
        $this->db->select("fcps_bds_applicant.*"); 
        $this->db->from("fcps_bds_applicant");	
        return $rec = $this->db->get();
        // echo $this->db->last_query();
    }
  	public function get_fcps_mbbs_applicant($id)
	{

        $this->db->where(array("criteria_for_fcps_applicant.deleted"=>0,"criteria_for_fcps_applicant.id"=>$id));

        $this->db->select("criteria_for_fcps_applicant.*,criteria_for_fcps_option.label as medCollege,hj.label as houseJ,exp.label as exper");

        $this->db->from("criteria_for_fcps_applicant");
      	$this->db->join("criteria_for_fcps_option","criteria_for_fcps_option.id = criteria_for_fcps_applicant.graduation_medical_college","left");
        $this->db->join("criteria_for_fcps_option as hj","hj.id = criteria_for_fcps_applicant.house_job","left");
        $this->db->join("criteria_for_fcps_option as exp","exp.id = criteria_for_fcps_applicant.experience","left");

        return $rec = $this->db->get();        

    }

    public function get_fcps_mbbs_records()
    {
        $this->db->where(array("criteria_for_fcps_applicant.deleted" => 0));
        $this->db->select("criteria_for_fcps_applicant.*");
        $this->db->from("criteria_for_fcps_applicant");			
		$this->db->group_by("email");
        return $rec = $this->db->get();
    }
  
    public function get_fcps_mbbs_record($id)
    { 
        $this->db->where(array("criteria_for_fcps_applicant.deleted" => 0, "criteria_for_fcps_applicant.id" => $id));
        $this->db->select("criteria_for_fcps_applicant.*"); 
        $this->db->from("criteria_for_fcps_applicant");	
        return $rec = $this->db->get();
        // echo $this->db->last_query();
    }
}



?>