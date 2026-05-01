<?php

namespace App\Http\Controllers;
use DB;
use Auth;
use Response;
use App\Permission;
use App\Servicetype;
use App\ServiceData;
use App\SurveyData;
use App\Marketingperson;
use App\Customerdata;
use App\Areacode;
use App\Employee;
use App\Ticket;
use App\Role;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index() {

        $data = [];
        return view('home', $data);
    }

    public function create_role(Request $request) {
        $data = [];
        $data['portals'] = DB::table('roles')->get();
        $sql = "SELECT permissions.* FROM permissions GROUP BY permissions.group_name, permissions.permission_name ORDER BY permissions.group_name ";
        $data['get_permission_data'] = DB::select($sql);

        if($request->submit) {

            $this->validate($request, [
                'portal_name'   => 'required',
                'role_name'   => 'required|min:2|max:20',
                'permission'   => 'required'
            ]);

            $role = new Role;
            $role->role_id = $request->portal_name;
            $role->role_name = $request->role_name;
            $role->permission_name = implode(", ", $request->permission);
            $role->created_by = Auth::user()->name;
            $role->save();

            return redirect('manage-role')->with('flash_msg', 'Role created successfully');

        }

        return view('role.create_role', $data);
    }

    public function edit_role(Request $request, $id) {
        $data = [];
        $data['portals'] = DB::table('roles')->get();
        $sql = "SELECT permissions.* FROM permissions GROUP BY permissions.group_name, permissions.permission_name ORDER BY permissions.group_name ";
        $data['get_permission_data'] = DB::select($sql);
        $data['get_data'] = Role::find($id);

        if($request->submit) {
            $this->validate($request, [
                'portal_name'   => 'required',
                'role_name'   => 'required|min:2|max:20',
                'permission'   => 'required'
            ]);

            $role = Role::find($id);
            $role->role_id = $request->portal_name;
            $role->role_name = $request->role_name;
            $role->permission_name = implode(", ", $request->permission);
            $role->created_by = Auth::user()->name;
            $role->save();

            return redirect('manage-role')->with('flash_msg', 'Role edited successfully');

        }

        return view('role.edit_role', $data);
    }

    public function manage_role() {
        if(!$this->permission_verify("create-device-mode")) {
            return redirect('home')->with('flash_msg', 'Permission not verified.');
        }
        $data = [];
        $data['get_record'] = Role::all();
        return view('role.manage_role', $data);
    }

    public function delete_role($id){
        $table = Role::find($id);
        $table->delete();
        return redirect('manage-role')->with('flash_msg', 'Role Deleted successfully');
    }

    public function marketing_home() {
        return view('marketing.home');
    }

    public function create_survey_form(Request $request) {
        $data = [];
        $data['service_types'] = Servicetype::where('status', 1)->orderby('service_type_name', 'asc')->get();
        $data['assigned'] = DB::select("SELECT marketingpersons.* FROM marketingpersons INNER JOIN users ON users.id=marketingpersons.user_id WHERE users.role=2");
        $data['marketings'] = Marketingperson::where("department", "Sales & Marketing")->get();

        if($request->submit) {

            $this->validate($request, [
                'client_name'   => 'required|min:2|max:100',
                'contact_name'   => 'required',
                'contact_no'   => 'required',
                'contact_email'   => 'required',
                'lat_long'   => 'required',
                'service_name'   => 'required',
                'marketing_person'   => 'required',
                'assigned_to'   => 'required',
                'media'   => 'required',
            ]);
            $survey = new SurveyData;
            $survey->client_name = $request->client_name;
            $survey->address = $request->address;
            $survey->contact_name = $request->contact_name;
            $survey->contact_no = $request->contact_no;
            $survey->contact_email = $request->contact_email;
            $survey->lat_long = $request->lat_long;
            $survey->service_name = $request->service_name;
            $survey->marketing_person = $request->marketing_person;
            $survey->assigned_to = $request->assigned_to;
            $survey->bw = $request->bw;
            $survey->media = $request->media;
            $survey->deadline = $request->deadline;
            $survey->remarks = $request->remarks;
            $survey->created_by = Auth::user()->id;
            $survey->save();

            return redirect('manage-survey')->with('flash_msg', 'Survey request created successfully');

        }

        return view('marketing.create_survey_form', $data);
    }

    public function manage_survey() {
        $data = [];
        $data['get_record'] = SurveyData::where('created_by', Auth::user()->id)->get();
        return view('marketing.manage_survey', $data);
    }

    public function view_survey_report(Request $request, $id) {

        $data = [];
        $data['service_types'] = Servicetype::orderby('service_type_name', 'asc')->get();
        $data['media'] = SurveyData::where('id', $id)->first()->media;
        $data['pops'] = DB::select("SELECT * FROM switchnames GROUP BY pop_name ORDER BY pop_name");
        $data['v'] = SurveyData::where('id', $id)->first();

        if($request->submit) {

            $this->validate($request, [
                'radio_device'   => 'required',
                'connected_pop'   => 'required',
                'building_height'   => 'required',
                'tower_height'   => 'required',
                'lan_fiber'   => 'required',
                'power'   => 'required',
                'bw_upgradation'   => 'required',
                'remarks'   => 'required',
                'feasibility'   => 'required',
                'survey_validity'   => 'required'
            ]);

            $survey = SurveyData::find($id);
            $survey->radio_device = $request->radio_device;
            $survey->connected_pop = $request->connected_pop;
            $survey->building_height = $request->building_height;
            $survey->tower_height = $request->tower_height;
            $survey->lan_fiber = $request->lan_fiber;
            $survey->power = $request->power;
            $survey->bw_upgradation = $request->bw_upgradation;
            $survey->remarks = $request->remarks;
            $survey->feasibility = $request->feasibility;
            $survey->survey_validity = $request->survey_validity;
            $survey->updated_by = Auth::user()->name;
            $survey->save();

            return redirect('survey-request')->with('flash_msg', 'Survey report updated successfully');

        }

        return view('marketing.view_survey_report', $data);

    }

    public function add_client($form_type, $survey_id) {
        $data = [];
        $data['area_codes'] = Areacode::all();
        $data['form_type'] = $form_type;
        $data['survey_id'] = $survey_id;
        $data['service_id'] = Servicetype::where('service_type_name', $form_type)->first()->id;
        $data['assign'] = DB::select("SELECT m.*, u.name AS u_name FROM marketingpersons AS m INNER JOIN users AS u ON m.user_id=u.id WHERE u.role=2");
        $data['marketings'] = Marketingperson::where('department', 'Sales & Marketing')->orderby('name')->get();

        return view('marketing.add_client', $data);
    }

    public function primary_phase(Request $request) {

        $year = date("y");
        $number = Customerdata::where('area_code', $request->data_area_code)->get();
        $number = count($number)+1;
        $custom_id = "MN".$request->data_area_code.$year.sprintf("%04d", $number);

        $cus_data = new Customerdata;

        $cus_data->client_id = $custom_id;
        $cus_data->service_name = 'data';
        $cus_data->date = $request->data_date;
        $cus_data->advice_no = $request->data_advice_no;
        $cus_data->client_name = $request->data_client_name;
        $cus_data->area_code = $request->data_area_code;
        $cus_data->service_type = $request->data_service_type;
        
        $cus_data->ert = $request->data_ert;
        $cus_data->branch = $request->data_branch;
        $cus_data->address = $request->data_address;
        $cus_data->design_assign = $request->data_assign_design;
        $cus_data->cable_assign = $request->data_assign_cable;
        $cus_data->fusion_assign = $request->data_assign_fusion;
        $cus_data->link_assign = $request->data_assign_link;
        $cus_data->survey_id = $request->survey_id;
        $cus_data->contact_person_1 = $request->data_contact_1;
        $cus_data->contact_person_2 = $request->data_contact_2;
        $cus_data->contact_person_3 = $request->data_contact_3;
        $cus_data->contact_person_4 = $request->data_contact_4;
        $cus_data->contact_person_5 = $request->data_contact_5;
        $cus_data->contact_person_6 = $request->data_contact_6;
        $cus_data->phone_1 = $request->data_phone_1;
        $cus_data->phone_2 = $request->data_phone_2;
        $cus_data->phone_3 = $request->data_phone_3;
        $cus_data->phone_4 = $request->data_phone_4;
        $cus_data->phone_5 = $request->data_phone_5;
        $cus_data->phone_6 = $request->data_phone_6;
        $cus_data->email_1 = $request->data_email_1;
        $cus_data->email_2 = $request->data_email_2;
        $cus_data->email_3 = $request->data_email_3;
        $cus_data->email_4 = $request->data_email_4;
        $cus_data->email_5 = $request->data_email_5;
        $cus_data->email_6 = $request->data_email_6;
        $cus_data->current_stage = "Primary";
        $cus_data->marketing_person = $request->data_marketing_person;
        $cus_data->primary_contact = $request->data_primary_contact;

        $cus_data->district = $request->district;
        $cus_data->created_by = Auth::user()->id;
        $cus_data->save();

        // insert data to the service data
        $service_data = new ServiceData;
        $service_data->customer_id = $cus_data->id;
        $service_data->service_id = $request->service_id;
        $service_data->created_by = Auth::user()->name;
        $service_data->created_at = date("Y-m-d");
        $service_data->status = 1;
        $service_data->save();

        // update survey status
        $survey_data = SurveyData::find($request->survey_id);
        $survey_data->client_status = 1;
        $survey_data->client_id = $cus_data->id;
        $survey_data->service_data_id = $service_data->id;
        $survey_data->save();


        // add user to the cacti db
        file_get_contents("http://202.164.212.116:4949/post_cacti.php?password=entertech&cacti_user=$custom_id&cacti_pass=".md5(1234));

        // $data = "<h4>Client added to the primary phase successfully</h4>";
        return Response::json(array('success'=>true, 'last_insert_id'=>$cus_data->id, 'service_data_id'=>$service_data->id), 200);
        echo $data;
        exit;

    }

    public function change_password(Request $request) {

        $data = [];
        $action = Input::get('submit');

        if($action == "Change") {
            $this->validate($request, [
                'new_password'   => 'required',
                'confirm_password' => 'required'
            ]);
            if(strlen($request->new_password) < 4) {
                return redirect()->back()->with('flash_msg', 'Password must be 6 or more than 6 character');
            }

            if($request->new_password !== $request->confirm_password) {
                return redirect()->back()->with('flash_msg', 'New password & Confirm Password didn\'t match');
            }

            $change_pass = User::find(Auth::user()->id);
            $change_pass->password = bcrypt($request->new_password);
            $change_pass->save();


            return redirect('change_password')->with('flash_msg', 'Password changed successfully');
        }

        return view('change_password', $data);

    }

}
