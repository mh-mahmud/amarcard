<?php

namespace App\Http\Controllers;

use DB;
use Mail;
use Auth;
use Excel;
use Response;
use Validator;
use Carbon\Carbon;
use App\User;
use App\Ticket;
use App\Category;
use App\SubCategory;
use App\Priority;
use App\Direction;
use App\Acpowerstatus;
use App\Feed;
use App\Uplink;
use App\Areacode;
use App\Devicemodel;
use App\Devicename;
use App\Employee;
use App\Linktype;
use App\Servicetype;
use App\ServiceData;
use App\Subclient;
use App\Hostgroup;
use App\Msservice;
use App\Switchname;
use App\Marketingperson;
use App\Customerdata;
use App\DesignWork;
use App\CableWork;
use App\FusionWork;
use App\LinkInformation;
use App\Contenttableone;
use App\Contenttabletwo;
use App\Upstreaminternet;
use App\Ticketlog;
use App\Eventlog;
use App\Information;
use App\Resolution;
use App\Assignlog;
use App\Rootcause;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;


class CustomerController extends Controller
{
    public function create_customer() {

        /*$papana = file_get_contents("http://116.193.219.155:8037/rnd/?hostname=hasan&ipaddress=191.168.19.11");
        dd($papana);

        // aurguments
        - client name,
        - ipaddress
        - host group name
        - host group string

        */

        $data = [];
        $data['area_codes'] = Areacode::all();
        $data['service_types'] = Servicetype::where('status', 1)->orderby('service_type_name', 'asc')->get();
        $data['link_types'] = Linktype::all();
        $data['sub_clients'] = Subclient::all();
        $data['assign'] = Employee::all();
        $data['devices'] = Devicename::all();
        $data['models'] = Devicemodel::all();
        $data['hosts'] = Hostgroup::all();
        $data['switchs'] = Switchname::all();
        $data['marketings'] = Marketingperson::where('department', 'Sales & Marketing')->orderby('name')->get();
        $data['msservices'] = Msservice::all();
        // $data['pops'] = DB::select("SELECT DISTINCT pop_name FROM switchnames ORDER BY pop_name");
        $data['pops'] = DB::select("SELECT * FROM switchnames GROUP BY pop_name ORDER BY pop_name");

    	return view("customer.create_customer2", $data);
    }

    public function manage_customer() {
        
        $data = array();
        $total_customers = DB::select("SELECT count(*) AS TOT_CUST FROM customer_data");
        $data['total_customers'] = count($total_customers) ? $total_customers[0]->TOT_CUST : 0;
        $design_phase = DB::select("SELECT count(*) AS DESIGN_PHASE FROM customer_data WHERE current_stage='Design'");
        $data['design_phase'] = count($design_phase) ? $design_phase[0]->DESIGN_PHASE : 0;
        $cable_work = DB::select("SELECT count(*) AS CABLE_WORK FROM customer_data WHERE current_stage='Cable'");
        $data['cable_work'] = count($cable_work) ? $cable_work[0]->CABLE_WORK : 0;

        $fusion_work = DB::select("SELECT count(*) AS FUSION_WORK FROM customer_data WHERE current_stage='Fusion'");
        $data['fusion_work'] = count($fusion_work) ? $fusion_work[0]->FUSION_WORK : 0;

        $link_info = DB::select("SELECT count(*) AS LINK_INFO FROM customer_data WHERE current_stage='Link'");
        $data['link_info'] = count($link_info) ? $link_info[0]->LINK_INFO : 0;

        $assigned_users = DB::select("SELECT count(*) AS ASS_USER FROM customer_data WHERE assign<>'' ");
        $data['assigned_users'] = count($assigned_users) ? $assigned_users[0]->ASS_USER : 0;
        $primary_phase = DB::select("SELECT count(*) AS PRI_PHASE FROM customer_data WHERE current_stage='Primary'");
        $data['primary_phase'] = count($primary_phase) ? $primary_phase[0]->PRI_PHASE : 0;

        // baracudda, microsoft, vps & hosting data
        $barracuda_client = DB::select("SELECT count(*) AS BARRACUDA FROM customer_data WHERE service_name='barracuda'");
        $data['barracuda_client'] = count($barracuda_client) ? $barracuda_client[0]->BARRACUDA : 0;
        $vps_client = DB::select("SELECT count(*) AS VPS FROM customer_data WHERE service_name='vps'");
        $data['vps_client'] = count($vps_client) ? $vps_client[0]->VPS : 0;
        $microsoft_client = DB::select("SELECT count(*) AS MICRO FROM customer_data WHERE service_name='microsoft'");
        $data['microsoft_client'] = count($microsoft_client) ? $microsoft_client[0]->MICRO : 0;
        $hosting_client = DB::select("SELECT count(*) AS HOSTING FROM customer_data WHERE service_name='hosting'");
        $data['hosting_client'] = count($hosting_client) ? $hosting_client[0]->HOSTING : 0;

        $data['get_record'] = DB::select("SELECT * FROM customer_data GROUP BY service_name");

        // up query is not used right now for the change of structure
        $data['service_types'] = Servicetype::where('status', 1)->get();
        // dd($data['service_types']);

        $data['total_tickets'] = 0;

        // return view("customer.manage_customer", $data);
        return view("customer.manage_customer_new", $data);
    }

    public function data_customers() {
        $data = array();
        $data['get_record'] = Customerdata::where('service_name', 'data')->get();
        $data['service_types'] = Servicetype::where('service_type_name', '!=', 'Data')->get();
        $data['customer_type'] = "Data";
        // dd($data);
        return view('customer.all_customers', $data);
    }

    public function internet_customers() {
        $data = array();
        $data['get_record'] = Customerdata::where('service_name', 'internet')->get();
        $data['service_types'] = Servicetype::all();
        $data['customer_type'] = "Internet";
        // dd($data);
        return view('customer.all_customers', $data);
    }

    public function ipt_customers() {
        $data = array();
        $data['get_record'] = Customerdata::where('service_name', 'ipt')->get();
        $data['service_types'] = Servicetype::all();
        $data['customer_type'] = "IPT";
        // dd($data);
        return view('customer.all_customers', $data);
    }

    public function microsoft_customers() {
        $data = array();
        $data['get_record'] = Customerdata::where('service_name', 'microsoft')->get();
        $data['service_types'] = Servicetype::all();
        $data['customer_type'] = "Microsoft";
        // dd($data);
        return view('customer.all_customers', $data);
    }

    public function vps_customers() {
        $data = array();
        $data['get_record'] = Customerdata::where('service_name', 'vps')->get();
        $data['service_types'] = Servicetype::all();
        $data['customer_type'] = "VPS";
        // dd($data);
        return view('customer.all_customers', $data);
    }

    public function barracuda_customers() {
        $data = array();
        $data['get_record'] = Customerdata::where('service_name', 'barracuda')->get();
        $data['service_types'] = Servicetype::all();
        $data['customer_type'] = "Barracuda";
        // dd($data);
        return view('customer.all_customers', $data);
    }

    public function all_customers($service_id) {
        $data = array();
        $data['service_id'] = $service_id;
        $data['service_name'] = Servicetype::where('id', $service_id)->first()->service_type_name;
        $data['get_record'] = DB::select("SELECT sd.id AS service_data_id, sd.customer_id, sd.service_id, cd.* FROM customer_data AS cd INNER JOIN service_data AS sd ON cd.id=sd.customer_id WHERE sd.service_id='{$service_id}'");

        // $data['get_record'] = Customerdata::all();
        $data['service_types'] = Servicetype::all();
        return view('customer.all_customers', $data);
    }

    public function design_phase_customers() {
        $data = array();
        $data['get_record'] = Customerdata::all()->where('current_stage', 'Design');
        return view('customer.design_phase_customers', $data);
    }

    public function cable_work_customers() {
        $data = array();
        $data['get_record'] = Customerdata::all()->where('current_stage', 'Cable');
        return view('customer.cable_work_customers', $data);
    }

    public function fusion_work_customers() {
        $data = array();
        $data['get_record'] = Customerdata::all()->where('current_stage', 'Fusion');
        return view('customer.fusion_work_customers', $data);
    }

    public function link_information_customers() {
        $data = array();
        $data['get_record'] = Customerdata::all()->where('current_stage', 'Link');
        return view('customer.link_information_customers', $data);
    }

    public function assign_users() {
        $data = array();
        $data['get_record'] = DB::select("SELECT * FROM customer_data WHERE assign<>'' ");
        return view('customer.assign_users', $data);
    }


    /*********sub clients *****/
    public function create_sub_client(Request $request) {
        $data = [];
        $action = Input::get('submit', 'none');
        // $organisation_id = Auth::user()->organisation_id;
        // $data['field_record'] = Subscribersfield::where('organisation_id', '=', $organisation_id)->get();

        if($action == "Submit") {
            $this->validate($request, [
                'name'   => 'required|min:2|max:20',
                'description' => 'required|max:255|min:5',
            ]);

            $subclient = new Subclient;
            $subclient->name = $request->name;
            $subclient->description = $request->description;
            $subclient->created_by = Auth::user()->name;
            $subclient->save();

            return redirect('manage-sub-client')->with('flash_msg', 'Sub-client added successfully');
        }

        return view('customer.create_sub_client', $data);
    }
    public function edit_sub_client($id){
        
        $data = DB::table('subclients')->where('id','=',$id)->get()->first();
        return view('customer.edit_subclient',compact('data'));

    }
    public function update_sub_client(Request $request,$id){
        $this->validate($request, [
                'name'   => 'required|min:2|max:20',
                'description' => 'required|max:255|min:5',
            ]);
            
            $subclient = Subclient::find($id);
            $subclient->name = $request->name;
            $subclient->description = $request->description;
            $subclient->updated_by = Auth::user()->name;
            $subclient->save();
            return redirect('manage-sub-client')->with('flash_msg', 'Sub-client Updated successfully');
    }
    public function delete_sub_client($id){
        $table = Subclient::find($id);
        $table->delete();
        return redirect('manage-sub-client')->with('flash_msg', 'Sub-client Deleted successfully');
    }

    public function manage_sub_client() {
        $data = [];
        $data['get_record'] = Subclient::all();
        return view('customer.manage_sub_client', $data);
    }
    /********* end sub clients*****/


    /********* host group *****/
    public function create_host_group(Request $request) {
        $data = [];
        $action = Input::get('submit', 'none');
        // $organisation_id = Auth::user()->organisation_id;
        // $data['field_record'] = Subscribersfield::where('organisation_id', '=', $organisation_id)->get();

        if($action == "Submit") {
            $this->validate($request, [
                'group_name'   => 'required|min:2|max:20',
                'group_description' => 'required|max:255|min:5',
            ]);

            $hostgroup = new Hostgroup;
            $hostgroup->group_name = $request->group_name;
            $hostgroup->group_description = $request->group_description;
            $hostgroup->created_by = Auth::user()->name;
            $hostgroup->save();

            return redirect('manage-host-group')->with('flash_msg', 'Host group added successfully');
        }

        return view('customer.host.create_host_group', $data);
    }
    public function edit_host_group($id){
        
        $data = DB::table('hostgroups')->where('id','=',$id)->get()->first();
        return view('customer.host.edit_host_group',compact('data'));

    }
    public function update_host_group(Request $request,$id){
        $this->validate($request, [
                'group_name'   => 'required|min:2|max:20',
                'group_description' => 'required|max:255|min:5',
            ]);
            
            $subclient = Hostgroup::find($id);
            $subclient->group_name = $request->group_name;
            $subclient->group_description = $request->group_description;
            $subclient->updated_by = Auth::user()->name;
            $subclient->save();
            return redirect('manage-host-group')->with('flash_msg', 'Host group updated successfully');
    }
    public function delete_host_group($id){
        $table = Hostgroup::find($id);
        $table->delete();
        return redirect('manage-host-group')->with('flash_msg', 'Host Group Deleted successfully');
    }

    public function manage_host_group() {
        $data = [];
        $data['get_record'] = Hostgroup::all();
        return view('customer.host.manage_host_group', $data);
    }
    /********* end host group *****/


    /********* switch name *****/
    public function create_sw_name(Request $request) {
        $data = [];
        $action = Input::get('submit', 'none');

        if($action == "Submit") {
            $this->validate($request, [
                'pop_name'   => 'required|min:2|max:200',
                'sw_name'   => 'required|min:2|max:200',
                // 'sw_description' => 'required|max:255|min:5',
                'sw_ip' => 'required|max:255|min:4',
                'power_status' => 'required',
                // 'sw_location' => 'required|max:255|min:4',
                'sw_remarks' => 'max:255|min:4'
            ]);

            $swname = new Switchname;
            $swname->pop_name = $request->pop_name;
            $swname->sw_name = $request->sw_name;
            $swname->sw_description = $request->sw_description;
            $swname->sw_ip = $request->sw_ip;
            $swname->zone = $request->zone;
            $swname->power_status = $request->power_status;
            $swname->sw_location = $request->sw_location;
            $swname->sw_remarks = $request->sw_remarks;
            $swname->created_by = Auth::user()->name;
            $swname->save();

            return redirect('manage-sw-name')->with('flash_msg', 'Switch name created successfully');
        }

        return view('customer.switch.create_sw_name', $data);
    }
    public function edit_sw_name($id){
        
        $data = DB::table('switchnames')->where('id','=',$id)->get()->first();
        return view('customer.switch.edit_sw_name',compact('data'));

    }
    public function update_sw_name(Request $request,$id){
        $this->validate($request, [
                'pop_name'   => 'required|min:2|max:200',
                'sw_name'   => 'required|min:2|max:200',
                // 'sw_description' => 'required|max:255|min:5',
                'sw_ip' => 'required|max:255|min:4',
                'power_status' => 'required',
                // 'sw_location' => 'required|max:255|min:4',
                'sw_remarks' => 'max:255|min:4'
            ]);
            
            $swname = Switchname::find($id);
            $swname->pop_name = $request->pop_name;
            $swname->sw_name = $request->sw_name;
            $swname->sw_description = $request->sw_description;
            $swname->sw_ip = $request->sw_ip;
            $swname->zone = $request->zone;
            $swname->power_status = $request->power_status;
            $swname->sw_location = $request->sw_location;
            $swname->sw_remarks = $request->sw_remarks;
            $swname->updated_by = Auth::user()->name;
            $swname->save();
            return redirect('manage-sw-name')->with('flash_msg', 'Switch name updated successfully');
    }
    public function delete_sw_name($id){
        $table = Switchname::find($id);
        $table->delete();
        return redirect('manage-sw-name')->with('flash_msg', 'Switch name deleted successfully');
    }

    public function manage_sw_name() {
        $data = [];
        $data['get_record'] = Switchname::all();
        return view('customer.switch.manage_sw_name', $data);
    }
    /********* end switch name *****/


    /********* marketing person *****/
    public function create_marketing_person(Request $request) {

        if($request->ajax()) {
            $ajax_str = '<select id="func_role" class="form-control" name="func_role">';
            $portal_id = $request->portal_id;
            $ajax_data = DB::select("SELECT * FROM role WHERE role_id='{$portal_id}'");

            foreach($ajax_data as $av) {
                $ajax_str .= "<option value='".$av->id."'>".$av->role_name."</option>";
            }
            $ajax_str .= "</select>";
            echo $ajax_str;
            return;
        }

        $data = [];
        $data['roles'] = DB::select("SELECT * FROM roles");
        $data['func_roles'] = DB::select("SELECT * FROM role");
        $data['all_users'] = User::all();
        $action = Input::get('submit', 'none');

        if($action == "Submit") {
            $this->validate($request, [
                'name'   => 'required|min:2|max:200',
                'email' => 'required|unique:users|max:255|min:5',
                'contact_no'   => 'required|min:2|max:20',
                'designation'   => 'required|min:2',
                'department'   => 'required|min:2',
                'role_name'   => 'required'
            ]);

            $marketing = new Marketingperson;
            $marketing->panel_id = $request->role_name;
            $marketing->role_id = $request->func_role;
            $marketing->name = $request->name;
            $marketing->email = $request->email;
            $marketing->contact_no = $request->contact_no;
            $marketing->designation = $request->designation;
            $marketing->department = $request->department;
            $marketing->created_by = Auth::user()->name;
            $marketing->save();

            // inser data to user table
            $data1 = new User;
            // $emailtoken =  str_random(10);
            $data1->name = $request->name;
            $data1->email = $request->email;
            $data1->mobile = $request->contact_no;
            $data1->designation = $request->designation;
            $data1->department = $request->department;
            $data1->password = bcrypt("123456");
            $data1->verified = 1;
            $data1->role = $request->role_name;
            $data1->func_role_id = $request->func_role;
            $data1->head_id = $request->dep_head;
            $data1->supervisor_id = $request->dep_supervisor;
            $data1->save();
            $last_insert_id = $data1->id;

            $update = Marketingperson::find($marketing->id);
            $update->user_id = $last_insert_id;
            $update->save();


            return redirect('manage-marketing-person')->with('flash_msg', 'Employee created successfully');
        }

        return view('customer.marketing.create_marketing_person', $data);
    }
    public function edit_marketing_person($id){
        $data = [];
        $data['roles'] = DB::select("SELECT * FROM roles");
        $data['func_roles'] = DB::select("SELECT * FROM role");
        $data['all_users'] = User::all();
        $data['data'] = DB::table('marketingpersons')->where('id','=',$id)->get()->first();
        return view('customer.marketing.edit_marketing_person', $data);

    }
    public function update_marketing_person(Request $request,$id){
        $this->validate($request, [
                'name'   => 'required|min:2|max:200',
                'email' => 'required|max:255|min:5',
                'contact_no'   => 'required|min:2|max:20',
                'designation'   => 'required|min:2',
                'department'   => 'required|min:2'
            ]);
            
            $marketing = Marketingperson::find($id);
            $marketing->name = $request->name;
            $marketing->email = $request->email;
            $marketing->contact_no = $request->contact_no;
            $marketing->designation = $request->designation;
            $marketing->department = $request->department;
            $marketing->updated_by = Auth::user()->name;
            $marketing->save();

            // update user
            $user_id = $marketing->user_id;
            // if($request->dep_head || $request->dep_supervisor) {
                $user = User::find($user_id);
                $user->email = $request->email;
                $user->head_id = $request->dep_head;
                $user->supervisor_id = $request->dep_supervisor;
                $user->department = $request->department;
                $user->designation = $request->designation;
                $user->save();
            // }

            return redirect('manage-marketing-person')->with('flash_msg', 'Employee updated successfully');
    }
    public function delete_marketing_person($id){
        $table = Marketingperson::find($id);
        $table->delete();
        return redirect('manage-marketing-person')->with('flash_msg', 'Employee deleted successfully');
    }

    public function manage_marketing_person() {
        $data = [];
        // $data['get_record'] = DB::select("SELECT * FROM marketingpersons");
        $data['get_record'] = Marketingperson::all();
        // dd($data);
        return view('customer.marketing.manage_marketing_person', $data);
    }
    /********* end marketing person *****/


    /********* ms services *****/
    public function create_ms_service(Request $request) {
        $data = [];
        $action = Input::get('submit', 'none');

        if($action == "Submit") {
            $this->validate($request, [
                'service_name'   => 'required|min:2|max:20',
                'service_description' => 'required|max:255|min:5',
            ]);

            $msgroup = new Msservice;
            $msgroup->service_name = $request->service_name;
            $msgroup->service_description = $request->service_description;
            $msgroup->created_by = Auth::user()->name;
            $msgroup->save();

            return redirect('manage-ms-service')->with('flash_msg', 'MS service added successfully');
        }

        return view('customer.msservice.create_ms_service', $data);
    }
    public function edit_ms_service($id){
        
        $data = DB::table('msservices')->where('id','=',$id)->get()->first();
        return view('customer.msservice.edit_ms_service',compact('data'));

    }
    public function update_ms_service(Request $request,$id){
        $this->validate($request, [
                'service_name'   => 'required|min:2|max:20',
                'service_description' => 'required|max:255|min:5',
            ]);
            
            $msservice = Msservice::find($id);
            $msservice->service_name = $request->service_name;
            $msservice->service_description = $request->service_description;
            $msservice->updated_by = Auth::user()->name;
            $msservice->save();
            return redirect('manage-ms-service')->with('flash_msg', 'MS Service updated successfully');
    }
    public function delete_ms_service($id){
        $table = Msservice::find($id);
        $table->delete();
        return redirect('manage-ms-service')->with('flash_msg', 'MS Service Deleted Successfully');
    }

    public function manage_ms_service() {
        $data = [];
        $data['get_record'] = Msservice::all();
        return view('customer.msservice.manage_ms_service', $data);
    }
    /********* end ms services *****/



    /*********area code*****/
    public function create_area_code() {
    	return view('customer.create_area_code');
    }

    public function store_area_code(Request $request) {
        $this->validate($request, [
            'area_name'   => 'required|min:2|max:20',
            'area_code' => 'required|max:255|min:1',
        ]);

        $area = new Areacode;
        $area->area_name = $request->area_name;
        $area->area_code = $request->area_code;
        $area->coordinator = $request->coordinator;
        $area->contact_number = $request->contact_number;
        $area->created_by = Auth::user()->name;
        $area->save();

        return redirect('manage-area-code')->with('flash_msg', 'Area-code added successfully');
    
    }
    public function manage_area_code() {
        $data = [];
        $data['get_record'] = Areacode::all();
        return view('customer.manage_area_code', $data);
    }
    public function edit_area_code($id){
        
        $data = DB::table('areacodes')->where('id','=',$id)->get()->first();
        return view('customer.edit_area_code',compact('data'));

    }
    public function update_area_code(Request $request,$id){

        $this->validate($request, [
            'area_name'   => 'required|min:2|max:20',
            'area_code' => 'required|max:255|min:1',
        ]);

        $area = Areacode::find($id);
        $area->area_name = $request->area_name;
        $area->area_code = $request->area_code;
        $area->coordinator = $request->coordinator;
        $area->contact_number = $request->contact_number;
        $area->updated_by = Auth::user()->name;
        $area->save();

        return redirect('manage-area-code')->with('flash_msg', 'Area-code updated successfully');
    
    }

    public function delete_area_code($id){
        $table = Areacode::find($id);
        $table->delete();
        return redirect('manage-area-code')->with('flash_msg', 'Area code Deleted successfully');
    }
    /*********area code*****/

    /*******service type**********/
    public function create_service_type() {
        return view('customer.create_service_type');
    }

    public function store_service_type(Request $request) {
        $this->validate($request, [
            'name'   => 'required|min:2|max:20',
            'description' => 'required|max:255|min:1',
        ]);

        $service = new Servicetype;
        $service->service_type_name = $request->name;
        $service->service_type_description = $request->description;
        $service->created_by = Auth::user()->name;
        $service->save();

        return redirect('manage-service-type')->with('flash_msg', 'Service-type added successfully');
    
    }
    public function manage_service_type() {
        $data = [];
        $data['get_record'] = Servicetype::all();
        return view('customer.manage_service_type', $data);
    }
    public function edit_service_type($id){
        
        $data = DB::table('servicetypes')->where('id','=',$id)->get()->first();
        return view('customer.edit_service_type',compact('data'));

    }
    public function update_service_type(Request $request,$id){

        $this->validate($request, [
            'name'   => 'required|min:2|max:20',
            'description' => 'required|max:255|min:1',
        ]);

        $service = Servicetype::find($id);
        $service->service_type_name = $request->name;
        $service->service_type_description = $request->description;
        $service->updated_by = Auth::user()->name;
        $service->save();

        return redirect('manage-service-type')->with('flash_msg', 'Service-type updated successfully');
    
    }

    public function delete_service_type($id){
        $table = Servicetype::find($id);
        $table->delete();
        return redirect('manage-service-type')->with('flash_msg', 'Service-type Deleted successfully');
    }
    /*******service type**********/
    /*******link type**********/
    public function create_link_type() {
        return view('customer.create_link_type');
    }

    public function store_link_type(Request $request) {
        $this->validate($request, [
            'name'   => 'required|min:2|max:20',
            'description' => 'required|max:255|min:1',
        ]);

        $link = new Linktype;
        $link->link_type_name = $request->name;
        $link->link_type_description = $request->description;
        $link->created_by = Auth::user()->name;
        $link->save();

        return redirect('manage-link-type')->with('flash_msg', 'Link-type added successfully');
    
    }
    public function manage_link_type() {
        $data = [];
        $data['get_record'] = Linktype::all();
        return view('customer.manage_link_type', $data);
    }
    public function edit_link_type($id){
        
        $data = DB::table('linktypes')->where('id','=',$id)->get()->first();
        return view('customer.edit_link_type',compact('data'));

    }
    public function update_link_type(Request $request,$id){

        $this->validate($request, [
            'name'   => 'required|min:2|max:20',
            'description' => 'required|max:255|min:1',
        ]);

        $service = Linktype::find($id);
        $service->link_type_name = $request->name;
        $service->link_type_description = $request->description;
        $service->updated_by = Auth::user()->name;
        $service->save();

        return redirect('manage-link-type')->with('flash_msg', 'Link-type updated successfully');
    
    }

    public function delete_link_type($id){
        $table = Linktype::find($id);
        $table->delete();
        return redirect('manage-link-type')->with('flash_msg', 'Link-type Deleted successfully');
    }
    /*******link type**********/
    /*******Employee**********/
    public function create_employee() {
        return view('customer.create_employee');
    }

    public function store_employee(Request $request) {
        $this->validate($request, [
            'name'   => 'required|min:2|max:20',
            'description' => 'required|max:255|min:1',
        ]);

        $link = new Employee;
        $link->employee_name = $request->name;
        $link->employee_details = $request->description;
        $link->created_by = Auth::user()->name;
        $link->save();

        return redirect('manage-employee')->with('flash_msg', 'Employee added successfully');
    
    }
    public function manage_employee() {
        $data = [];
        $data['get_record'] = Employee::all();
        return view('customer.manage_employee', $data);
    }
    public function edit_employee($id){
        
        $data = DB::table('employee')->where('id','=',$id)->get()->first();
        return view('customer.edit_employee',compact('data'));

    }
    public function update_employee(Request $request,$id){

        $this->validate($request, [
            'name'   => 'required|min:2|max:20',
            'description' => 'required|max:255|min:1',
        ]);

        $service = Employee::find($id);
        $service->employee_name = $request->name;
        $service->employee_details = $request->description;
        $service->updated_by = Auth::user()->name;
        $service->save();

        return redirect('manage-employee')->with('flash_msg', 'Employee updated successfully');
    
    }

    public function delete_employee($id){
        $table = Employee::find($id);
        $table->delete();
        return redirect('manage-employee')->with('flash_msg', 'Employee Deleted successfully');
    }
    /*******link type**********/
    /***********Device********/
    public function create_device_name() {
        return view('customer.create_device_name');
    }

    public function store_device_name(Request $request) {
        $this->validate($request, [
            'name'   => 'required|min:2|max:20',
            'description' => 'required|max:255|min:1',
        ]);

        $link = new Devicename;
        $link->device_name = $request->name;
        $link->device_description = $request->description;
        $link->created_by = Auth::user()->name;
        $link->save();

        return redirect('manage-device-name')->with('flash_msg', 'Device added successfully');
    }

    public function manage_device_name() {
        $data = [];
        $data['get_record'] = Devicename::all();
        return view('customer.manage_device_name', $data);
    }
    public function edit_device_name($id){
        
        $data = DB::table('devicenames')->where('id','=',$id)->get()->first();
        return view('customer.edit_device_name',compact('data'));

    }

    public function update_device_name(Request $request,$id){

        $this->validate($request, [
            'name'   => 'required|min:2|max:20',
            'description' => 'required|max:255|min:1',
        ]);

        $service = Devicename::find($id);
        $service->device_name = $request->name;
        $service->device_description = $request->description;
        $service->updated_by = Auth::user()->name;
        $service->save();

        return redirect('manage-device-name')->with('flash_msg', 'Device updated successfully');
    
    }

    public function delete_device_name($id){
        $table = Devicename::find($id);
        $table->delete();
        return redirect('manage-device-name')->with('flash_msg', 'Device Deleted successfully');
    }
    
    /***********Device********/
    public function create_device_model() {
        $data = [];
        $data['get_record'] = Devicename::all();
    	return view('customer.create_device_model', $data);
    }

    public function manage_device_model() {
        $data = [];
        $data['get_record'] = Devicemodel::all();
        return view('customer.manage_device_model', $data);
    }

    public function store_device_model(Request $request) {
        $this->validate($request, [
            'device_id'   => 'required',
            'model_name'   => 'required|min:2|max:20',
            'model_description' => 'required|max:255|min:5',
        ]);

        $link = new Devicemodel;
        $link->device_id = $request->device_id;
        $link->model_name = $request->model_name;
        $link->model_description = $request->model_description;
        $link->created_by = Auth::user()->name;
        $link->save();

        return redirect('manage-device-model')->with('flash_msg', 'Device Model added successfully');
    }

    public function edit_device_model($id){
        // $data = [];
        $data = DB::table('devicemodels')->where('id','=',$id)->get()->first();
        return view('customer.edit_device_model',compact('data'));

    }

    // code for data client
    public function data_primary_phase(Request $request) {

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
        $cus_data->imp_supervisor = $request->data_imp_supervisor;
        $cus_data->design_supervisor = $request->data_design_supervisor;
        $cus_data->assign = $request->data_assign;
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
        $cus_data->created_by = Auth::user()->name;
        $cus_data->save();

        // insert data to the service data
        $service_data = new ServiceData;
        $service_data->customer_id = $cus_data->id;
        $service_data->service_id = $request->service_id;
        $service_data->created_by = Auth::user()->name;
        $service_data->created_at = date("Y-m-d");
        $service_data->status = 1;
        $service_data->save();

        // add user to the cacti db
        file_get_contents("http://202.164.212.116:4949/post_cacti.php?password=entertech&cacti_user=$custom_id&cacti_pass=".md5(1234));

        // $data = "<h4>Client added to the primary phase successfully</h4>";
        return Response::json(array('success'=>true, 'last_insert_id'=>$cus_data->id, 'service_data_id'=>$service_data->id), 200);
        echo $data;
        exit;

    }

    public function data_design_phase(Request $request) {

        $design_phase = new DesignWork;

        $design_phase->service_data_id = $request->service_data_id;
        $design_phase->customer_id = $request->customer_id;
        $design_phase->service_id = $request->service_id;
        $design_phase->pri_pop_name = $request->pop_name;
        $design_phase->pri_device_name = $request->device_name;
        $design_phase->pri_sw_port = $request->data_data_pri_sw_port;
        $design_phase->pri_tx_rx_type = $request->data_pri_tx_rx_type;
        $design_phase->pri_fibar_plan = $request->data_pri_fibar_plan;
        $design_phase->pri_existing_fiber = $request->data_pri_existing_fiber;
        $design_phase->pri_existing_fibar_details = $request->data_pri_existing_fibar_details;
        $design_phase->pri_implement_as_design = $request->data_pri_implement_as_design;
        $design_phase->pri_design_etr = $request->data_pri_design_etr;
        $design_phase->pri_design_assign = $request->data_pri_design_assign;
        $design_phase->pri_design_remarks = $request->data_pri_design_remarks;
        $design_phase->pri_attachment = $request->attachment;

        $design_phase->rdn_pop_name = $request->rdn_pop_name;
        $design_phase->rdn_device_name = $request->rdn_device_name;
        $design_phase->rdn_sw_port = $request->data_rdn_sw_port;
        $design_phase->rdn_tx_rx_type = $request->data_rdn_tx_rx_type;
        $design_phase->rdn_fibar_plan = $request->data_rdn_fibar_plan;
        $design_phase->rdn_existing_fiber = $request->data_rdn_existing_fiber;
        $design_phase->rdn_existing_fibar_details = $request->data_rdn_existing_fibar_details;
        $design_phase->rdn_implement_as_design = $request->data_rdn_implement_as_design;
        $design_phase->rdn_design_etr = $request->data_rdn_design_etr;
        $design_phase->rdn_design_assign = $request->data_rdn_design_assign;
        $design_phase->rdn_design_remarks = $request->data_rdn_design_remarks;
        $design_phase->rdn_attachment = $request->rdn_attachment;

        $design_phase->pri_device_ip = $request->data_pri_sw_ip;
        $design_phase->rdn_device_ip = $request->data_rdn_sw_ip;

        $design_phase->save();
        if($request->data_stage_design != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->data_stage_design]);
        }

        $data = "<h4>Client added to the design phase successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }

    public function data_cable_phase(Request $request) {

        $cable_phase = new CableWork;

        $cable_phase->service_data_id = $request->service_data_id;
        $cable_phase->customer_id = $request->customer_id;
        $cable_phase->service_id = $request->service_id;
        $cable_phase->pri_fiber_core = $request->data_pri_fiber_core;
        $cable_phase->pri_core_length = $request->data_pri_core_length;
        $cable_phase->pri_cable_reading = $request->data_pri_cable_reading;
        $cable_phase->pri_cable_work_ert = $request->data_pri_cable_work_ert;
        $cable_phase->pri_cable_work_done_by = $request->data_pri_cable_work_done_by;
        $cable_phase->pri_supervised_by = $request->data_pri_supervised_by;
        $cable_phase->pri_cable_work_assign = $request->data_pri_cable_work_assign;

        $cable_phase->rdn_fiber_core = $request->data_rdn_fiber_core;
        $cable_phase->rdn_core_length = $request->data_rdn_core_length;
        $cable_phase->rdn_cable_reading = $request->data_rdn_cable_reading;
        $cable_phase->rdn_cable_work_ert = $request->data_rdn_cable_work_ert;
        $cable_phase->rdn_cable_work_done_by = $request->data_rdn_cable_work_done_by;
        $cable_phase->rdn_supervised_by = $request->data_rdn_supervised_by;
        $cable_phase->rdn_cable_work_assign = $request->data_rdn_cable_work_assign;
        
        $cable_phase->save();

        if($request->data_stage_cable != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->data_stage_cable]);
        }

        $data = "<h4>Cable Work Data Inserted Successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }

    public function data_fusion_phase(Request $request) {

        $fusion_work = new FusionWork;

        $fusion_work->service_data_id = $request->service_data_id;
        $fusion_work->customer_id = $request->customer_id;
        $fusion_work->service_id = $request->service_id;
        $fusion_work->service_id = $request->service_id;
        $fusion_work->pri_fpc_tag = $request->data_pri_fpc_tag;
        $fusion_work->pri_utp_tag = $request->data_pri_utp_tag;
        $fusion_work->pri_ifc_nos = $request->data_pri_ifc_nos;
        $fusion_work->pri_dist_boom_cable = $request->data_pri_dist_boom_cable;
        $fusion_work->pri_dbx_fusion_by = $request->data_pri_dbx_fusion_by;
        $fusion_work->pri_cp_fusion_by = $request->data_pri_cp_fusion_by;
        $fusion_work->pri_other_fusion_by = $request->data_pri_other_fusion_by;
        $fusion_work->pri_fusion_work_ert = $request->data_pri_fusion_work_ert;
        $fusion_work->pri_fusion_imp_supervisior = $request->data_pri_fusion_imp_supervisior;
        $fusion_work->pri_fusion_tec_supervisor = $request->data_pri_fusion_tec_supervisor;
        $fusion_work->pri_fusion_work_assign = $request->data_pri_fusion_work_assign;
        $fusion_work->pri_dist_boom_cable_details = $request->data_pri_dist_boom_cable_details;
        $fusion_work->pri_device_name_1 = $request->data_device_name_1;
        $fusion_work->pri_device_name_2 = $request->data_device_name_2;
        $fusion_work->pri_device_name_3 = $request->data_device_name_3;
        $fusion_work->pri_device_name_4 = $request->data_device_name_4;
        $fusion_work->pri_device_model_1 = $request->data_device_model_1;
        $fusion_work->pri_device_model_2 = $request->data_device_model_2;
        $fusion_work->pri_device_model_3 = $request->data_device_model_3;
        $fusion_work->pri_device_model_4 = $request->data_device_model_4;

        $fusion_work->rdn_fpc_tag = $request->data_rdn_fpc_tag;
        $fusion_work->rdn_utp_tag = $request->data_rdn_utp_tag;
        $fusion_work->rdn_ifc_nos = $request->data_rdn_ifc_nos;
        $fusion_work->rdn_dist_boom_cable = $request->data_rdn_dist_boom_cable;
        $fusion_work->rdn_dbx_fusion_by = $request->data_rdn_dbx_fusion_by;
        $fusion_work->rdn_cp_fusion_by = $request->data_rdn_cp_fusion_by;
        $fusion_work->rdn_other_fusion_by = $request->data_rdn_other_fusion_by;
        $fusion_work->rdn_fusion_work_ert = $request->data_rdn_fusion_work_ert;
        $fusion_work->rdn_fusion_imp_supervisior = $request->data_rdn_fusion_imp_supervisior;
        $fusion_work->rdn_fusion_tec_supervisor = $request->data_rdn_fusion_tec_supervisor;
        $fusion_work->rdn_fusion_work_assign = $request->data_rdn_fusion_work_assign;
        $fusion_work->rdn_dist_boom_cable_details = $request->data_rdn_dist_boom_cable_details;
        $fusion_work->rdn_device_name_1 = $request->data_device_name_5;
        $fusion_work->rdn_device_name_2 = $request->data_device_name_6;
        $fusion_work->rdn_device_name_3 = $request->data_device_name_7;
        $fusion_work->rdn_device_name_4 = $request->data_device_name_8;
        $fusion_work->rdn_device_model_1 = $request->data_device_model_5;
        $fusion_work->rdn_device_model_2 = $request->data_device_model_6;
        $fusion_work->rdn_device_model_3 = $request->data_device_model_7;
        $fusion_work->rdn_device_model_4 = $request->data_device_model_8;
        
        $fusion_work->save();

        if($request->data_stage_fusion != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->data_stage_fusion]);
        }

        $data = "<h4>Fusion Work Data Inserted Successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }

    public function data_link_phase(Request $request) {

        $link_work = new LinkInformation;

        $link_work->service_data_id = $request->service_data_id;
        $link_work->customer_id = $request->customer_id;
        $link_work->service_id = $request->service_id;
        $link_work->pri_cfg_attachment = $request->data_cfg_attachment;
        $link_work->pri_ip = $request->data_pri_ip;
        $link_work->pri_sm = $request->data_pri_sm;
        $link_work->pri_gw = $request->data_pri_gw;
        $link_work->pri_valid_id = $request->data_pri_valid_id;
        $link_work->pri_bw = $request->data_pri_bw;
        $link_work->pri_routed_ip = $request->data_pri_routed_ip;
        $link_work->pri_cp_ip = $request->data_pri_cp_ip;
        $link_work->pri_radio_slave_ip = $request->data_pri_radio_slave_ip;
        $link_work->pri_radio_master_ip = $request->data_pri_radio_master_ip;
        $link_work->pri_host_group = $request->data_pri_host_group;
        $link_work->pri_monitoring_ip = $request->data_pri_monitoring_ip;
        $link_work->pri_link_work_assign = $request->data_pri_link_work_assign;
        $link_work->pri_link_imp_supervisor = $request->data_pri_link_imp_supervisor;
        $link_work->pri_link_work_ert = $request->data_pri_link_work_ert;
        $link_work->pri_link_tec_supervisor = $request->data_pri_link_tec_supervisor;
        $link_work->pri_link_remarks = $request->data_pri_link_remarks;
        $link_work->pri_ac_status = $request->data_pri_ac_status;
        $link_work->pri_signature_tec = $request->data_pri_signature_tec;
        $link_work->pri_signature_imp = $request->data_pri_signature_imp;
        $link_work->pri_link_work_assign_2 = $request->data_pri_link_work_assign_2;
        $link_work->pri_commissioning_date = $request->data_pri_commissioning_date;
        $link_work->pri_signature_design = $request->data_pri_signature_design;
        $link_work->pri_signature_unit_head = $request->data_pri_signature_unit_head;
        $link_work->pri_link_monitoring = $request->data_pri_link_monitoring;
        $link_work->pri_sch_sat_from = $request->pri_sch_sat_from;
        $link_work->pri_sch_sun_from = $request->pri_sch_sun_from;
        $link_work->pri_sch_mon_from = $request->pri_sch_mon_from;
        $link_work->pri_sch_tue_from = $request->pri_sch_tue_from;
        $link_work->pri_sch_wed_from = $request->pri_sch_wed_from;
        $link_work->pri_sch_thu_from = $request->pri_sch_thu_from;
        $link_work->pri_sch_fri_from = $request->pri_sch_fri_from;
        $link_work->pri_sch_sat_to = $request->pri_sch_sat_to;
        $link_work->pri_sch_sun_to = $request->pri_sch_sun_to;
        $link_work->pri_sch_mon_to = $request->pri_sch_mon_to;
        $link_work->pri_sch_tue_to = $request->pri_sch_tue_to;
        $link_work->pri_sch_wed_to = $request->pri_sch_wed_to;
        $link_work->pri_sch_thu_to = $request->pri_sch_thu_to;
        $link_work->pri_sch_fri_to = $request->pri_sch_fri_to;

        $link_work->rdn_cfg_attachment = $request->data_cfg_attachment_2;
        $link_work->rdn_ip = $request->data_rdn_ip;
        $link_work->rdn_sm = $request->data_rdn_sm;
        $link_work->rdn_gw = $request->data_rdn_gw;
        $link_work->rdn_valid_id = $request->data_rdn_valid_id;
        $link_work->rdn_bw = $request->data_rdn_bw;
        $link_work->rdn_routed_ip = $request->data_rdn_routed_ip;
        $link_work->rdn_cp_ip = $request->data_rdn_cp_ip;
        $link_work->rdn_radio_slave_ip = $request->data_rdn_radio_slave_ip;
        $link_work->rdn_radio_master_ip = $request->data_rdn_radio_master_ip;
        $link_work->rdn_host_group = $request->data_rdn_host_group;
        $link_work->rdn_monitoring_ip = $request->data_rdn_monitoring_ip;
        $link_work->rdn_link_work_assign = $request->data_rdn_link_work_assign;
        $link_work->rdn_link_imp_supervisor = $request->data_rdn_link_imp_supervisor;
        $link_work->rdn_link_work_ert = $request->data_rdn_link_work_ert;
        $link_work->rdn_link_tec_supervisor = $request->data_rdn_link_tec_supervisor;
        $link_work->rdn_link_remarks = $request->data_rdn_link_remarks;
        $link_work->rdn_ac_status = $request->data_rdn_ac_status;
        $link_work->rdn_signature_tec = $request->data_rdn_signature_tec;
        $link_work->rdn_signature_imp = $request->data_rdn_signature_imp;
        $link_work->rdn_link_work_assign_2 = $request->data_rdn_link_work_assign_2;
        $link_work->rdn_commissioning_date = $request->data_rdn_commissioning_date;
        $link_work->rdn_signature_design = $request->data_rdn_signature_design;
        $link_work->rdn_signature_unit_head = $request->data_rdn_signature_unit_head;
        $link_work->rdn_link_monitoring = $request->data_rdn_link_monitoring;
        $link_work->rdn_sch_sat_from = $request->rdn_sch_sat_from;
        $link_work->rdn_sch_sun_from = $request->rdn_sch_sun_from;
        $link_work->rdn_sch_mon_from = $request->rdn_sch_mon_from;
        $link_work->rdn_sch_tue_from = $request->rdn_sch_tue_from;
        $link_work->rdn_sch_wed_from = $request->rdn_sch_wed_from;
        $link_work->rdn_sch_thu_from = $request->rdn_sch_thu_from;
        $link_work->rdn_sch_fri_from = $request->rdn_sch_fri_from;
        $link_work->rdn_sch_sat_to = $request->rdn_sch_sat_to;
        $link_work->rdn_sch_sun_to = $request->rdn_sch_sun_to;
        $link_work->rdn_sch_mon_to = $request->rdn_sch_mon_to;
        $link_work->rdn_sch_tue_to = $request->rdn_sch_tue_to;
        $link_work->rdn_sch_wed_to = $request->rdn_sch_wed_to;
        $link_work->rdn_sch_thu_to = $request->rdn_sch_thu_to;
        $link_work->rdn_sch_fri_to = $request->rdn_sch_fri_to;

        $link_work->pri_link_type = $request->pri_data_link_type;
        $link_work->rdn_link_type = $request->rdn_data_link_type;

        $link_work->pri_source_location = $request->data_pri_source_location;
        $link_work->pri_destination_location = $request->data_pri_destination_location;
        $link_work->pri_link_provider = $request->data_pri_link_provider;
        $link_work->rdn_source_location = $request->data_rdn_source_location;
        $link_work->rdn_destination_location = $request->data_rdn_destination_location;
        $link_work->rdn_link_provider = $request->data_rdn_link_provider;

        $link_work->pri_bw_type = $request->data_pri_bw_type;
        $link_work->rdn_bw_type = $request->data_rdn_bw_type;
        
        $link_work->save();

        if($request->data_stage_link != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->data_stage_link]);
        }

        // this code used for getting internal network image file
        /*if($request->link_monitoring != '-1') {
            $client_name = Customerdata::where('id', '=', $request->customer_id)->first()->client_name;
            $ipaddress = $link_work->pri_ip;
            $host_group_name =$link_work->pri_host_group;


            // host str update
            $host_group_str = Hostgroup::where('group_name', '=', $host_group_name)->first();
            $group_name = $host_group_str->group_string;
            $group_string = "";
            if($group_name) {
                $group_string = $group_name . "," . $client_name;
            }
            else {
                $group_string = $client_name;
            }
          
            file_get_contents("http://116.193.219.155:8037/rnd/?clientname=".$client_name."&ipaddress=".$ipaddress."&hostgroup=".$host_group_name."&hostgroupstr=".$group_string);
            DB::table('hostgroups')->where('id', $host_group_str->id)->update(['group_string' => $group_string]);
        }*/

        $data = "<h4>Link Information Inserted Successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }
    // end code for data client


    // code for internet client
    public function int_primary_phase(Request $request) {

        $year = date("y");
        $number = Customerdata::where('area_code', $request->int_area_code)->get();
        $number = count($number)+1;
        $custom_id = "MN".$request->int_area_code.$year.sprintf("%04d", $number);

        $cus_data = new Customerdata;

        $cus_data->client_id = $custom_id;
        $cus_data->service_name = 'Internet';
        $cus_data->date = $request->int_date;
        $cus_data->advice_no = $request->int_advice_no;
        $cus_data->client_name = $request->int_client_name;
        $cus_data->area_code = $request->int_area_code;
        $cus_data->service_type = $request->int_service_type;
        
        $cus_data->ert = $request->int_ert;
        $cus_data->branch = $request->int_branch;
        $cus_data->address = $request->int_address;
        $cus_data->imp_supervisor = $request->int_imp_supervisor;
        $cus_data->design_supervisor = $request->int_design_supervisor;
        $cus_data->assign = $request->int_assign;
        $cus_data->contact_person_1 = $request->int_contact_1;
        $cus_data->contact_person_2 = $request->int_contact_2;
        $cus_data->contact_person_3 = $request->int_contact_3;
        $cus_data->contact_person_4 = $request->int_contact_4;
        $cus_data->contact_person_5 = $request->int_contact_5;
        $cus_data->contact_person_6 = $request->int_contact_6;
        $cus_data->phone_1 = $request->int_phone_1;
        $cus_data->phone_2 = $request->int_phone_2;
        $cus_data->phone_3 = $request->int_phone_3;
        $cus_data->phone_4 = $request->int_phone_4;
        $cus_data->phone_5 = $request->int_phone_5;
        $cus_data->phone_6 = $request->int_phone_6;
        $cus_data->email_1 = $request->int_email_1;
        $cus_data->email_2 = $request->int_email_2;
        $cus_data->email_3 = $request->int_email_3;
        $cus_data->email_4 = $request->int_email_4;
        $cus_data->email_5 = $request->int_email_5;
        $cus_data->email_6 = $request->int_email_6;
        $cus_data->current_stage = "Primary";
        $cus_data->marketing_person = $request->int_marketing_person;
        $cus_data->primary_contact = $request->int_primary_contact;

        $cus_data->district = $request->district;
        $cus_data->created_by = Auth::user()->name;
        $cus_data->save();

        // insert data to the service data
        $service_data = new ServiceData;
        $service_data->customer_id = $cus_data->id;
        $service_data->service_id = $request->service_id;
        $service_data->created_by = Auth::user()->name;
        $service_data->created_at = date("Y-m-d");
        $service_data->status = 1;
        $service_data->save();

        // $data = "<h4>Client added to the primary phase successfully</h4>";
        return Response::json(array('success'=>true, 'last_insert_id'=>$cus_data->id, 'service_data_id'=>$service_data->id), 200);
        // echo $data;
        exit;

    }

    public function int_design_phase(Request $request) {

        $design_phase = new DesignWork;

        $design_phase->service_data_id = $request->service_data_id;
        $design_phase->customer_id = $request->customer_id;
        $design_phase->service_id = $request->service_id;
        $design_phase->pri_pop_name = $request->int_pop_name;
        $design_phase->pri_device_name = $request->int_device_name;
        $design_phase->pri_sw_port = $request->int_pri_sw_port;
        $design_phase->pri_tx_rx_type = $request->int_pri_tx_rx_type;
        $design_phase->pri_fibar_plan = $request->int_pri_fibar_plan;
        $design_phase->pri_existing_fiber = $request->int_pri_existing_fiber;
        $design_phase->pri_existing_fibar_details = $request->int_pri_existing_fibar_details;
        $design_phase->pri_implement_as_design = $request->int_pri_implement_as_design;
        $design_phase->pri_design_etr = $request->int_pri_design_etr;
        $design_phase->pri_design_assign = $request->int_pri_design_assign;
        $design_phase->pri_design_remarks = $request->int_pri_design_remarks;
        $design_phase->pri_attachment = $request->int_attachment;

        $design_phase->rdn_pop_name = $request->int_rdn_pop_name;
        $design_phase->rdn_device_name = $request->int_rdn_device_name;
        $design_phase->rdn_sw_port = $request->int_rdn_sw_port;
        $design_phase->rdn_tx_rx_type = $request->int_rdn_tx_rx_type;
        $design_phase->rdn_fibar_plan = $request->int_rdn_fibar_plan;
        $design_phase->rdn_existing_fiber = $request->int_rdn_existing_fiber;
        $design_phase->rdn_existing_fibar_details = $request->int_rdn_existing_fibar_details;
        $design_phase->rdn_implement_as_design = $request->int_rdn_implement_as_design;
        $design_phase->rdn_design_etr = $request->int_rdn_design_etr;
        $design_phase->rdn_design_assign = $request->int_rdn_design_assign;
        $design_phase->rdn_design_remarks = $request->int_rdn_design_remarks;
        $design_phase->rdn_attachment = $request->int_rdn_attachment;

        $design_phase->pri_device_ip = $request->int_pri_sw_ip;
        $design_phase->rdn_device_ip = $request->int_rdn_sw_ip;

        $design_phase->save();

        if($request->int_stage_design != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->int_stage_design]);
        }

        $data = "<h4>Client added to the design phase successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }

    public function int_cable_phase(Request $request) {

        $cable_phase = new CableWork;

        $cable_phase->service_data_id = $request->service_data_id;
        $cable_phase->customer_id = $request->customer_id;
        $cable_phase->service_id = $request->service_id;
        $cable_phase->pri_fiber_core = $request->int_pri_fiber_core;
        $cable_phase->pri_core_length = $request->int_pri_core_length;
        $cable_phase->pri_cable_reading = $request->int_pri_cable_reading;
        $cable_phase->pri_cable_work_ert = $request->int_pri_cable_work_ert;
        $cable_phase->pri_cable_work_done_by = $request->int_pri_cable_work_done_by;
        $cable_phase->pri_supervised_by = $request->int_pri_supervised_by;
        $cable_phase->pri_cable_work_assign = $request->int_pri_cable_work_assign;

        $cable_phase->rdn_fiber_core = $request->int_rdn_fiber_core;
        $cable_phase->rdn_core_length = $request->int_rdn_core_length;
        $cable_phase->rdn_cable_reading = $request->int_rdn_cable_reading;
        $cable_phase->rdn_cable_work_ert = $request->int_rdn_cable_work_ert;
        $cable_phase->rdn_cable_work_done_by = $request->int_rdn_cable_work_done_by;
        $cable_phase->rdn_supervised_by = $request->int_rdn_supervised_by;
        $cable_phase->rdn_cable_work_assign = $request->int_rdn_cable_work_assign;
        
        $cable_phase->save();

        if($request->int_stage_cable != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->int_stage_cable]);
        }

        $data = "<h4>Cable Work Data Inserted Successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }

    public function int_fusion_phase(Request $request) {

        $fusion_work = new FusionWork;

        $fusion_work->service_data_id = $request->service_data_id;
        $fusion_work->customer_id = $request->customer_id;
        $fusion_work->service_id = $request->service_id;
        $fusion_work->pri_fpc_tag = $request->int_pri_fpc_tag;
        $fusion_work->pri_utp_tag = $request->int_pri_utp_tag;
        $fusion_work->pri_ifc_nos = $request->int_pri_ifc_nos;
        $fusion_work->pri_dist_boom_cable = $request->int_pri_dist_boom_cable;
        $fusion_work->pri_dbx_fusion_by = $request->int_pri_dbx_fusion_by;
        $fusion_work->pri_cp_fusion_by = $request->int_pri_cp_fusion_by;
        $fusion_work->pri_other_fusion_by = $request->int_pri_other_fusion_by;
        $fusion_work->pri_fusion_work_ert = $request->int_pri_fusion_work_ert;
        $fusion_work->pri_fusion_imp_supervisior = $request->int_pri_fusion_imp_supervisior;
        $fusion_work->pri_fusion_tec_supervisor = $request->int_pri_fusion_tec_supervisor;
        $fusion_work->pri_fusion_work_assign = $request->int_pri_fusion_work_assign;
        $fusion_work->pri_dist_boom_cable_details = $request->int_pri_dist_boom_cable_details;
        $fusion_work->pri_device_name_1 = $request->int_device_name_1;
        $fusion_work->pri_device_name_2 = $request->int_device_name_2;
        $fusion_work->pri_device_name_3 = $request->int_device_name_3;
        $fusion_work->pri_device_name_4 = $request->int_device_name_4;
        $fusion_work->pri_device_model_1 = $request->int_device_model_1;
        $fusion_work->pri_device_model_2 = $request->int_device_model_2;
        $fusion_work->pri_device_model_3 = $request->int_device_model_3;
        $fusion_work->pri_device_model_4 = $request->int_device_model_4;

        $fusion_work->rdn_fpc_tag = $request->int_rdn_fpc_tag;
        $fusion_work->rdn_utp_tag = $request->int_rdn_utp_tag;
        $fusion_work->rdn_ifc_nos = $request->int_rdn_ifc_nos;
        $fusion_work->rdn_dist_boom_cable = $request->int_rdn_dist_boom_cable;
        $fusion_work->rdn_dbx_fusion_by = $request->int_rdn_dbx_fusion_by;
        $fusion_work->rdn_cp_fusion_by = $request->int_rdn_cp_fusion_by;
        $fusion_work->rdn_other_fusion_by = $request->int_rdn_other_fusion_by;
        $fusion_work->rdn_fusion_work_ert = $request->int_rdn_fusion_work_ert;
        $fusion_work->rdn_fusion_imp_supervisior = $request->int_rdn_fusion_imp_supervisior;
        $fusion_work->rdn_fusion_tec_supervisor = $request->int_rdn_fusion_tec_supervisor;
        $fusion_work->rdn_fusion_work_assign = $request->int_rdn_fusion_work_assign;
        $fusion_work->rdn_dist_boom_cable_details = $request->int_rdn_dist_boom_cable_details;
        $fusion_work->rdn_device_name_1 = $request->int_device_name_5;
        $fusion_work->rdn_device_name_2 = $request->int_device_name_6;
        $fusion_work->rdn_device_name_3 = $request->int_device_name_7;
        $fusion_work->rdn_device_name_4 = $request->int_device_name_8;
        $fusion_work->rdn_device_model_1 = $request->int_device_model_5;
        $fusion_work->rdn_device_model_2 = $request->int_device_model_6;
        $fusion_work->rdn_device_model_3 = $request->int_device_model_7;
        $fusion_work->rdn_device_model_4 = $request->int_device_model_8;
        
        $fusion_work->save();

        if($request->int_stage_fusion != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->int_stage_fusion]);
        }

        $data = "<h4>Fusion Work Data Inserted Successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }

    public function int_link_phase(Request $request) {

        $link_work = new LinkInformation;

        $link_work->service_data_id = $request->service_data_id;
        $link_work->customer_id = $request->customer_id;
        $link_work->service_id = $request->service_id;
        $link_work->pri_cfg_attachment = $request->int_cfg_attachment;
        $link_work->pri_ip = $request->int_pri_ip;
        $link_work->pri_sm = $request->int_pri_sm;
        $link_work->pri_gw = $request->int_pri_gw;
        $link_work->pri_valid_id = $request->int_pri_valid_id;
        $link_work->pri_bw = $request->int_pri_bw;
        $link_work->pri_routed_ip = $request->int_pri_routed_ip;
        $link_work->pri_cp_ip = $request->int_pri_cp_ip;
        $link_work->pri_radio_slave_ip = $request->int_pri_radio_slave_ip;
        $link_work->pri_radio_master_ip = $request->int_pri_radio_master_ip;
        $link_work->pri_host_group = $request->int_pri_host_group;
        $link_work->pri_monitoring_ip = $request->int_pri_monitoring_ip;
        $link_work->pri_link_work_assign = $request->int_pri_link_work_assign;
        $link_work->pri_link_imp_supervisor = $request->int_pri_link_imp_supervisor;
        $link_work->pri_link_work_ert = $request->int_pri_link_work_ert;
        $link_work->pri_link_tec_supervisor = $request->int_pri_link_tec_supervisor;
        $link_work->pri_link_remarks = $request->int_pri_link_remarks;
        $link_work->pri_ac_status = $request->int_pri_ac_status;
        $link_work->pri_signature_tec = $request->int_pri_signature_tec;
        $link_work->pri_signature_imp = $request->int_pri_signature_imp;
        $link_work->pri_link_work_assign_2 = $request->int_pri_link_work_assign_2;
        $link_work->pri_commissioning_date = $request->int_pri_commissioning_date;
        $link_work->pri_signature_design = $request->int_pri_signature_design;
        $link_work->pri_signature_unit_head = $request->int_pri_signature_unit_head;
        $link_work->pri_link_monitoring = $request->int_pri_link_monitoring;
        $link_work->pri_sch_sat_from = $request->pri_sch_sat_from;
        $link_work->pri_sch_sun_from = $request->pri_sch_sun_from;
        $link_work->pri_sch_mon_from = $request->pri_sch_mon_from;
        $link_work->pri_sch_tue_from = $request->pri_sch_tue_from;
        $link_work->pri_sch_wed_from = $request->pri_sch_wed_from;
        $link_work->pri_sch_thu_from = $request->pri_sch_thu_from;
        $link_work->pri_sch_fri_from = $request->pri_sch_fri_from;
        $link_work->pri_sch_sat_to = $request->pri_sch_sat_to;
        $link_work->pri_sch_sun_to = $request->pri_sch_sun_to;
        $link_work->pri_sch_mon_to = $request->pri_sch_mon_to;
        $link_work->pri_sch_tue_to = $request->pri_sch_tue_to;
        $link_work->pri_sch_wed_to = $request->pri_sch_wed_to;
        $link_work->pri_sch_thu_to = $request->pri_sch_thu_to;
        $link_work->pri_sch_fri_to = $request->pri_sch_fri_to;

        $link_work->rdn_cfg_attachment = $request->int_cfg_attachment_2;
        $link_work->rdn_ip = $request->int_rdn_ip;
        $link_work->rdn_sm = $request->int_rdn_sm;
        $link_work->rdn_gw = $request->int_rdn_gw;
        $link_work->rdn_valid_id = $request->int_rdn_valid_id;
        $link_work->rdn_bw = $request->int_rdn_bw;
        $link_work->rdn_routed_ip = $request->int_rdn_routed_ip;
        $link_work->rdn_cp_ip = $request->int_rdn_cp_ip;
        $link_work->rdn_radio_slave_ip = $request->int_rdn_radio_slave_ip;
        $link_work->rdn_radio_master_ip = $request->int_rdn_radio_master_ip;
        $link_work->rdn_host_group = $request->int_rdn_host_group;
        $link_work->rdn_monitoring_ip = $request->int_rdn_monitoring_ip;
        $link_work->rdn_link_work_assign = $request->int_rdn_link_work_assign;
        $link_work->rdn_link_imp_supervisor = $request->int_rdn_link_imp_supervisor;
        $link_work->rdn_link_work_ert = $request->int_rdn_link_work_ert;
        $link_work->rdn_link_tec_supervisor = $request->int_rdn_link_tec_supervisor;
        $link_work->rdn_link_remarks = $request->int_rdn_link_remarks;
        $link_work->rdn_ac_status = $request->int_rdn_ac_status;
        $link_work->rdn_signature_tec = $request->int_rdn_signature_tec;
        $link_work->rdn_signature_imp = $request->int_rdn_signature_imp;
        $link_work->rdn_link_work_assign_2 = $request->int_rdn_link_work_assign_2;
        $link_work->rdn_commissioning_date = $request->int_rdn_commissioning_date;
        $link_work->rdn_signature_design = $request->int_rdn_signature_design;
        $link_work->rdn_signature_unit_head = $request->int_rdn_signature_unit_head;
        $link_work->rdn_link_monitoring = $request->int_rdn_link_monitoring;
        $link_work->rdn_sch_sat_from = $request->rdn_sch_sat_from;
        $link_work->rdn_sch_sun_from = $request->rdn_sch_sun_from;
        $link_work->rdn_sch_mon_from = $request->rdn_sch_mon_from;
        $link_work->rdn_sch_tue_from = $request->rdn_sch_tue_from;
        $link_work->rdn_sch_wed_from = $request->rdn_sch_wed_from;
        $link_work->rdn_sch_thu_from = $request->rdn_sch_thu_from;
        $link_work->rdn_sch_fri_from = $request->rdn_sch_fri_from;
        $link_work->rdn_sch_sat_to = $request->rdn_sch_sat_to;
        $link_work->rdn_sch_sun_to = $request->rdn_sch_sun_to;
        $link_work->rdn_sch_mon_to = $request->rdn_sch_mon_to;
        $link_work->rdn_sch_tue_to = $request->rdn_sch_tue_to;
        $link_work->rdn_sch_wed_to = $request->rdn_sch_wed_to;
        $link_work->rdn_sch_thu_to = $request->rdn_sch_thu_to;
        $link_work->rdn_sch_fri_to = $request->rdn_sch_fri_to;

        $link_work->pri_link_type = $request->pri_int_link_type;
        $link_work->rdn_link_type = $request->rdn_int_link_type;

        $link_work->pri_source_location = $request->int_pri_source_location;
        $link_work->pri_destination_location = $request->int_pri_destination_location;
        $link_work->pri_link_provider = $request->int_pri_link_provider;
        $link_work->rdn_source_location = $request->int_rdn_source_location;
        $link_work->rdn_destination_location = $request->int_rdn_destination_location;
        $link_work->rdn_link_provider = $request->int_rdn_link_provider;

        $link_work->pri_bw_type = $request->int_pri_bw_type;
        $link_work->rdn_bw_type = $request->int_rdn_bw_type;
        
        $link_work->save();

        if($request->int_stage_link != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->int_stage_link]);
        }

        $data = "<h4>Link Information Inserted Successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }
    // end code for internet client


    // code for content client
    public function content_primary_phase(Request $request) {

        $year = date("y");
        $number = Customerdata::where('area_code', $request->content_area_code)->get();
        $number = count($number)+1;
        $custom_id = "MN".$request->content_area_code.$year.sprintf("%04d", $number);

        $cus_data = new Customerdata;

        $cus_data->client_id = $custom_id;
        $cus_data->service_name = 'Internet';
        $cus_data->date = $request->content_date;
        $cus_data->advice_no = $request->content_advice_no;
        $cus_data->client_name = $request->content_client_name;
        $cus_data->area_code = $request->content_area_code;
        $cus_data->service_type = $request->content_service_type;
        
        $cus_data->ert = $request->content_ert;
        $cus_data->branch = $request->content_branch;
        $cus_data->address = $request->content_address;
        $cus_data->imp_supervisor = $request->content_imp_supervisor;
        $cus_data->design_supervisor = $request->content_design_supervisor;
        $cus_data->assign = $request->content_assign;
        $cus_data->contact_person_1 = $request->content_contact_1;
        $cus_data->contact_person_2 = $request->content_contact_2;
        $cus_data->contact_person_3 = $request->content_contact_3;
        $cus_data->contact_person_4 = $request->content_contact_4;
        $cus_data->contact_person_5 = $request->content_contact_5;
        $cus_data->contact_person_6 = $request->content_contact_6;
        $cus_data->phone_1 = $request->content_phone_1;
        $cus_data->phone_2 = $request->content_phone_2;
        $cus_data->phone_3 = $request->content_phone_3;
        $cus_data->phone_4 = $request->content_phone_4;
        $cus_data->phone_5 = $request->content_phone_5;
        $cus_data->phone_6 = $request->content_phone_6;
        $cus_data->email_1 = $request->content_email_1;
        $cus_data->email_2 = $request->content_email_2;
        $cus_data->email_3 = $request->content_email_3;
        $cus_data->email_4 = $request->content_email_4;
        $cus_data->email_5 = $request->content_email_5;
        $cus_data->email_6 = $request->content_email_6;
        $cus_data->current_stage = "Primary";
        $cus_data->marketing_person = $request->content_marketing_person;
        $cus_data->primary_contact = $request->content_primary_contact;

        $cus_data->district = $request->district;
        $cus_data->created_by = Auth::user()->name;
        $cus_data->save();

        // insert data to the service data
        $service_data = new ServiceData;
        $service_data->customer_id = $cus_data->id;
        $service_data->service_id = $request->service_id;
        $service_data->created_by = Auth::user()->name;
        $service_data->created_at = date("Y-m-d");
        $service_data->status = 1;
        $service_data->save();

        // $data = "<h4>Client added to the primary phase successfully</h4>";
        return Response::json(array('success'=>true, 'last_insert_id'=>$cus_data->id, 'service_data_id'=>$service_data->id), 200);
        // echo $data;
        exit;

    }

    public function content_design_phase(Request $request) {

        $design_phase = new DesignWork;

        $design_phase->service_data_id = $request->service_data_id;
        $design_phase->customer_id = $request->customer_id;
        $design_phase->service_id = $request->service_id;
        $design_phase->pri_pop_name = $request->content_pop_name;
        $design_phase->pri_device_name = $request->content_device_name;
        $design_phase->pri_sw_port = $request->content_pri_sw_port;
        $design_phase->pri_design_etr = $request->content_pri_design_etr;
        $design_phase->pri_design_assign = $request->content_pri_design_assign;
        $design_phase->pri_design_remarks = $request->content_pri_design_remarks;
        $design_phase->pri_attachment = $request->content_attachment;

        $design_phase->rdn_pop_name = $request->content_rdn_pop_name;
        $design_phase->rdn_device_name = $request->content_rdn_device_name;
        $design_phase->rdn_sw_port = $request->content_rdn_sw_port;
        $design_phase->rdn_design_etr = $request->content_rdn_design_etr;
        $design_phase->rdn_design_assign = $request->content_rdn_design_assign;
        $design_phase->rdn_design_remarks = $request->content_rdn_design_remarks;
        $design_phase->rdn_attachment = $request->content_rdn_attachment;

        $design_phase->pri_device_ip = $request->content_pri_sw_ip;
        $design_phase->rdn_device_ip = $request->content_rdn_sw_ip;

        $design_phase->save();

        if($request->content_stage_design != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->content_stage_design]);
        }

        $data = "<h4>Client added to the design phase successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }

    public function content_link_phase(Request $request) {

        $link_work = new LinkInformation;

        $link_work->service_data_id = $request->service_data_id;
        $link_work->customer_id = $request->customer_id;
        $link_work->service_id = $request->service_id;
        $link_work->pri_cfg_attachment = $request->content_cfg_attachment;
        $link_work->pri_ip = $request->content_pri_ip;
        $link_work->pri_sm = $request->content_pri_sm;
        $link_work->pri_gw = $request->content_pri_gw;
        $link_work->pri_valid_id = $request->content_pri_valid_id;
        $link_work->pri_bw = $request->content_pri_bw;
        $link_work->pri_routed_ip = $request->content_pri_routed_ip;
        $link_work->pri_cp_ip = $request->content_pri_cp_ip;
        $link_work->pri_radio_slave_ip = $request->content_pri_radio_slave_ip;
        $link_work->pri_radio_master_ip = $request->content_pri_radio_master_ip;
        $link_work->pri_host_group = $request->content_pri_host_group;
        $link_work->pri_monitoring_ip = $request->content_pri_monitoring_ip;
        $link_work->pri_link_work_assign = $request->content_pri_link_work_assign;
        $link_work->pri_link_imp_supervisor = $request->content_pri_link_imp_supervisor;
        $link_work->pri_link_work_ert = $request->content_pri_link_work_ert;
        $link_work->pri_link_tec_supervisor = $request->content_pri_link_tec_supervisor;
        $link_work->pri_link_remarks = $request->content_pri_link_remarks;
        $link_work->pri_ac_status = $request->content_pri_ac_status;
        $link_work->pri_signature_tec = $request->content_pri_signature_tec;
        $link_work->pri_signature_imp = $request->content_pri_signature_imp;
        $link_work->pri_link_work_assign_2 = $request->content_pri_link_work_assign_2;
        $link_work->pri_commissioning_date = $request->content_pri_commissioning_date;
        $link_work->pri_signature_design = $request->content_pri_signature_design;
        $link_work->pri_signature_unit_head = $request->content_pri_signature_unit_head;
        $link_work->pri_link_monitoring = $request->content_pri_link_monitoring;
        $link_work->pri_sch_sat_from = $request->pri_sch_sat_from;
        $link_work->pri_sch_sun_from = $request->pri_sch_sun_from;
        $link_work->pri_sch_mon_from = $request->pri_sch_mon_from;
        $link_work->pri_sch_tue_from = $request->pri_sch_tue_from;
        $link_work->pri_sch_wed_from = $request->pri_sch_wed_from;
        $link_work->pri_sch_thu_from = $request->pri_sch_thu_from;
        $link_work->pri_sch_fri_from = $request->pri_sch_fri_from;
        $link_work->pri_sch_sat_to = $request->pri_sch_sat_to;
        $link_work->pri_sch_sun_to = $request->pri_sch_sun_to;
        $link_work->pri_sch_mon_to = $request->pri_sch_mon_to;
        $link_work->pri_sch_tue_to = $request->pri_sch_tue_to;
        $link_work->pri_sch_wed_to = $request->pri_sch_wed_to;
        $link_work->pri_sch_thu_to = $request->pri_sch_thu_to;
        $link_work->pri_sch_fri_to = $request->pri_sch_fri_to;

        $link_work->rdn_cfg_attachment = $request->content_cfg_attachment_2;
        $link_work->rdn_ip = $request->content_rdn_ip;
        $link_work->rdn_sm = $request->content_rdn_sm;
        $link_work->rdn_gw = $request->content_rdn_gw;
        $link_work->rdn_valid_id = $request->content_rdn_valid_id;
        $link_work->rdn_bw = $request->content_rdn_bw;
        $link_work->rdn_routed_ip = $request->content_rdn_routed_ip;
        $link_work->rdn_cp_ip = $request->content_rdn_cp_ip;
        $link_work->rdn_radio_slave_ip = $request->content_rdn_radio_slave_ip;
        $link_work->rdn_radio_master_ip = $request->content_rdn_radio_master_ip;
        $link_work->rdn_host_group = $request->content_rdn_host_group;
        $link_work->rdn_monitoring_ip = $request->content_rdn_monitoring_ip;
        $link_work->rdn_link_work_assign = $request->content_rdn_link_work_assign;
        $link_work->rdn_link_imp_supervisor = $request->content_rdn_link_imp_supervisor;
        $link_work->rdn_link_work_ert = $request->content_rdn_link_work_ert;
        $link_work->rdn_link_tec_supervisor = $request->content_rdn_link_tec_supervisor;
        $link_work->rdn_link_remarks = $request->content_rdn_link_remarks;
        $link_work->rdn_ac_status = $request->content_rdn_ac_status;
        $link_work->rdn_signature_tec = $request->content_rdn_signature_tec;
        $link_work->rdn_signature_imp = $request->content_rdn_signature_imp;
        $link_work->rdn_link_work_assign_2 = $request->content_rdn_link_work_assign_2;
        $link_work->rdn_commissioning_date = $request->content_rdn_commissioning_date;
        $link_work->rdn_signature_design = $request->content_rdn_signature_design;
        $link_work->rdn_signature_unit_head = $request->content_rdn_signature_unit_head;
        $link_work->rdn_link_monitoring = $request->content_rdn_link_monitoring;
        $link_work->rdn_sch_sat_from = $request->rdn_sch_sat_from;
        $link_work->rdn_sch_sun_from = $request->rdn_sch_sun_from;
        $link_work->rdn_sch_mon_from = $request->rdn_sch_mon_from;
        $link_work->rdn_sch_tue_from = $request->rdn_sch_tue_from;
        $link_work->rdn_sch_wed_from = $request->rdn_sch_wed_from;
        $link_work->rdn_sch_thu_from = $request->rdn_sch_thu_from;
        $link_work->rdn_sch_fri_from = $request->rdn_sch_fri_from;
        $link_work->rdn_sch_sat_to = $request->rdn_sch_sat_to;
        $link_work->rdn_sch_sun_to = $request->rdn_sch_sun_to;
        $link_work->rdn_sch_mon_to = $request->rdn_sch_mon_to;
        $link_work->rdn_sch_tue_to = $request->rdn_sch_tue_to;
        $link_work->rdn_sch_wed_to = $request->rdn_sch_wed_to;
        $link_work->rdn_sch_thu_to = $request->rdn_sch_thu_to;
        $link_work->rdn_sch_fri_to = $request->rdn_sch_fri_to;

        $link_work->pri_link_type = $request->pri_content_link_type;
        $link_work->rdn_link_type = $request->rdn_content_link_type;

        $link_work->pri_bw_type = $request->content_pri_bw_type;
        $link_work->rdn_bw_type = $request->content_rdn_bw_type;

        $link_work->save();

        if(count($request->connected_point) || count($request->source_ip) || count($request->destination_ip) || count($request->bandwith) || count($request->poc) || count($request->remarks)) {
            for($i=0; $i<count($request->connected_point); $i++) {
                $table_one = new Contenttableone;
                $table_one->service_data_id = $request->service_data_id;
                $table_one->customer_id = $request->customer_id;
                $table_one->service_id = $request->service_id;
                $table_one->connected_point = $request->connected_point[$i];
                $table_one->source_ip = $request->source_ip[$i];
                $table_one->destination_ip = $request->destination_ip[$i];
                $table_one->bandwith = $request->bandwith[$i];
                $table_one->poc = $request->poc[$i];
                $table_one->remarks = $request->remarks[$i];
                $table_one->save();
            }
        }

        if(count($request->device) || count($request->owned_by) || count($request->managed_by) || count($request->tbl2_remarks)) {
            for($j=0; $j<count($request->device); $j++) {
                $table_two = new Contenttabletwo;
                $table_two->service_data_id = $request->service_data_id;
                $table_two->customer_id = $request->customer_id;
                $table_two->service_id = $request->service_id;
                $table_two->device = $request->device[$j];
                $table_two->owned_by = $request->owned_by[$j];
                $table_two->managed_by = $request->managed_by[$j];
                $table_two->remarks = $request->tbl2_remarks[$j];
                $table_two->save();
            }
        }

        if($request->content_stage_link != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->content_stage_link]);
        }

        $data = "<h4>Link Information Inserted Successfully</h4>";
        echo $data;
        exit;

    }
    // end code for content client ---------------------


    // code for upstream-internet client
    public function upstream_primary_phase(Request $request) {

        $year = date("y");
        $number = Customerdata::where('area_code', $request->upstream_area_code)->get();
        $number = count($number)+1;
        $custom_id = "MN".$request->upstream_area_code.$year.sprintf("%04d", $number);

        $cus_data = new Customerdata;

        $cus_data->client_id = $custom_id;
        $cus_data->service_name = 'upstream-internet';
        $cus_data->date = $request->upstream_date;
        $cus_data->client_name = $request->upstream_client_name;
        $cus_data->area_code = $request->upstream_area_code;
        $cus_data->service_type = $request->upstream_service_type;
        
        $cus_data->ert = $request->upstream_ert;
        $cus_data->address = $request->upstream_address;
        $cus_data->imp_supervisor = $request->upstream_imp_supervisor;
        $cus_data->design_supervisor = $request->upstream_design_supervisor;
        $cus_data->assign = $request->upstream_assign;
        $cus_data->contact_person_1 = $request->upstream_contact_1;
        $cus_data->contact_person_2 = $request->upstream_contact_2;
        $cus_data->contact_person_3 = $request->upstream_contact_3;
        $cus_data->contact_person_4 = $request->upstream_contact_4;
        $cus_data->contact_person_5 = $request->upstream_contact_5;
        $cus_data->contact_person_6 = $request->upstream_contact_6;
        $cus_data->phone_1 = $request->upstream_phone_1;
        $cus_data->phone_2 = $request->upstream_phone_2;
        $cus_data->phone_3 = $request->upstream_phone_3;
        $cus_data->phone_4 = $request->upstream_phone_4;
        $cus_data->phone_5 = $request->upstream_phone_5;
        $cus_data->phone_6 = $request->upstream_phone_6;
        $cus_data->email_1 = $request->upstream_email_1;
        $cus_data->email_2 = $request->upstream_email_2;
        $cus_data->email_3 = $request->upstream_email_3;
        $cus_data->email_4 = $request->upstream_email_4;
        $cus_data->email_5 = $request->upstream_email_5;
        $cus_data->email_6 = $request->upstream_email_6;
        $cus_data->current_stage = "Primary";
        $cus_data->primary_contact = $request->upstream_primary_contact;

        $cus_data->district = $request->district;
        $cus_data->created_by = Auth::user()->name;
        $cus_data->save();

        // insert data to the service data
        $service_data = new ServiceData;
        $service_data->customer_id = $cus_data->id;
        $service_data->service_id = $request->service_id;
        $service_data->created_by = Auth::user()->name;
        $service_data->created_at = date("Y-m-d");
        $service_data->status = 1;
        $service_data->save();

        // $data = "<h4>Client added to the primary phase successfully</h4>";
        return Response::json(array('success'=>true, 'last_insert_id'=>$cus_data->id, 'service_data_id'=>$service_data->id), 200);
        // echo $data;
        exit;

    }

    public function upstream_design_phase(Request $request) {

        $design_phase = new DesignWork;

        $design_phase->service_data_id = $request->service_data_id;
        $design_phase->customer_id = $request->customer_id;
        $design_phase->service_id = $request->service_id;
        $design_phase->pri_pop_name = $request->upstream_pop_name;
        $design_phase->pri_device_name = $request->upstream_device_name;
        $design_phase->pri_sw_port = $request->upstream_pri_sw_port;
        $design_phase->pri_design_etr = $request->upstream_pri_design_etr;
        $design_phase->pri_design_assign = $request->upstream_pri_design_assign;
        $design_phase->pri_design_remarks = $request->upstream_pri_design_remarks;
        $design_phase->pri_attachment = $request->upstream_attachment;

        $design_phase->rdn_pop_name = $request->upstream_rdn_pop_name;
        $design_phase->rdn_device_name = $request->upstream_rdn_device_name;
        $design_phase->rdn_sw_port = $request->upstream_rdn_sw_port;
        $design_phase->rdn_design_etr = $request->upstream_rdn_design_etr;
        $design_phase->rdn_design_assign = $request->upstream_rdn_design_assign;
        $design_phase->rdn_design_remarks = $request->upstream_rdn_design_remarks;
        $design_phase->rdn_attachment = $request->upstream_rdn_attachment;

        $design_phase->pri_device_ip = $request->upstream_pri_sw_ip;
        $design_phase->rdn_device_ip = $request->upstream_rdn_sw_ip;
        
        $design_phase->save();

        if($request->upstream_stage_design != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->upstream_stage_design]);
        }

        $data = "<h4>Client added to the design phase successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }

    public function upstream_link_phase(Request $request) {

        $link_work = new LinkInformation;

        $link_work->service_data_id = $request->service_data_id;
        $link_work->customer_id = $request->customer_id;
        $link_work->service_id = $request->service_id;
        $link_work->pri_cfg_attachment = $request->upstream_cfg_attachment;
        $link_work->pri_ip = $request->upstream_pri_ip;
        $link_work->pri_sm = $request->upstream_pri_sm;
        $link_work->pri_gw = $request->upstream_pri_gw;
        $link_work->pri_valid_id = $request->upstream_pri_valid_id;
        $link_work->pri_bw = $request->upstream_pri_bw;
        $link_work->pri_routed_ip = $request->upstream_pri_routed_ip;
        $link_work->pri_cp_ip = $request->upstream_pri_cp_ip;
        $link_work->pri_radio_slave_ip = $request->upstream_pri_radio_slave_ip;
        $link_work->pri_radio_master_ip = $request->upstream_pri_radio_master_ip;
        $link_work->pri_host_group = $request->upstream_pri_host_group;
        $link_work->pri_monitoring_ip = $request->upstream_pri_monitoring_ip;
        $link_work->pri_link_work_assign = $request->upstream_pri_link_work_assign;
        $link_work->pri_link_imp_supervisor = $request->upstream_pri_link_imp_supervisor;
        $link_work->pri_link_work_ert = $request->upstream_pri_link_work_ert;
        $link_work->pri_link_tec_supervisor = $request->upstream_pri_link_tec_supervisor;
        $link_work->pri_link_remarks = $request->upstream_pri_link_remarks;
        $link_work->pri_ac_status = $request->upstream_pri_ac_status;
        $link_work->pri_signature_tec = $request->upstream_pri_signature_tec;
        $link_work->pri_signature_imp = $request->upstream_pri_signature_imp;
        $link_work->pri_link_work_assign_2 = $request->upstream_pri_link_work_assign_2;
        $link_work->pri_commissioning_date = $request->upstream_pri_commissioning_date;
        $link_work->pri_signature_design = $request->upstream_pri_signature_design;
        $link_work->pri_signature_unit_head = $request->upstream_pri_signature_unit_head;
        $link_work->pri_link_monitoring = $request->upstream_pri_link_monitoring;
        $link_work->pri_sch_sat_from = $request->pri_sch_sat_from;
        $link_work->pri_sch_sun_from = $request->pri_sch_sun_from;
        $link_work->pri_sch_mon_from = $request->pri_sch_mon_from;
        $link_work->pri_sch_tue_from = $request->pri_sch_tue_from;
        $link_work->pri_sch_wed_from = $request->pri_sch_wed_from;
        $link_work->pri_sch_thu_from = $request->pri_sch_thu_from;
        $link_work->pri_sch_fri_from = $request->pri_sch_fri_from;
        $link_work->pri_sch_sat_to = $request->pri_sch_sat_to;
        $link_work->pri_sch_sun_to = $request->pri_sch_sun_to;
        $link_work->pri_sch_mon_to = $request->pri_sch_mon_to;
        $link_work->pri_sch_tue_to = $request->pri_sch_tue_to;
        $link_work->pri_sch_wed_to = $request->pri_sch_wed_to;
        $link_work->pri_sch_thu_to = $request->pri_sch_thu_to;
        $link_work->pri_sch_fri_to = $request->pri_sch_fri_to;

        $link_work->rdn_cfg_attachment = $request->upstream_cfg_attachment_2;
        $link_work->rdn_ip = $request->upstream_rdn_ip;
        $link_work->rdn_sm = $request->upstream_rdn_sm;
        $link_work->rdn_gw = $request->upstream_rdn_gw;
        $link_work->rdn_valid_id = $request->upstream_rdn_valid_id;
        $link_work->rdn_bw = $request->upstream_rdn_bw;
        $link_work->rdn_routed_ip = $request->upstream_rdn_routed_ip;
        $link_work->rdn_cp_ip = $request->upstream_rdn_cp_ip;
        $link_work->rdn_radio_slave_ip = $request->upstream_rdn_radio_slave_ip;
        $link_work->rdn_radio_master_ip = $request->upstream_rdn_radio_master_ip;
        $link_work->rdn_host_group = $request->upstream_rdn_host_group;
        $link_work->rdn_monitoring_ip = $request->upstream_rdn_monitoring_ip;
        $link_work->rdn_link_work_assign = $request->upstream_rdn_link_work_assign;
        $link_work->rdn_link_imp_supervisor = $request->upstream_rdn_link_imp_supervisor;
        $link_work->rdn_link_work_ert = $request->upstream_rdn_link_work_ert;
        $link_work->rdn_link_tec_supervisor = $request->upstream_rdn_link_tec_supervisor;
        $link_work->rdn_link_remarks = $request->upstream_rdn_link_remarks;
        $link_work->rdn_ac_status = $request->upstream_rdn_ac_status;
        $link_work->rdn_signature_tec = $request->upstream_rdn_signature_tec;
        $link_work->rdn_signature_imp = $request->upstream_rdn_signature_imp;
        $link_work->rdn_link_work_assign_2 = $request->upstream_rdn_link_work_assign_2;
        $link_work->rdn_commissioning_date = $request->upstream_rdn_commissioning_date;
        $link_work->rdn_signature_design = $request->upstream_rdn_signature_design;
        $link_work->rdn_signature_unit_head = $request->upstream_rdn_signature_unit_head;
        $link_work->rdn_link_monitoring = $request->upstream_rdn_link_monitoring;
        $link_work->rdn_sch_sat_from = $request->rdn_sch_sat_from;
        $link_work->rdn_sch_sun_from = $request->rdn_sch_sun_from;
        $link_work->rdn_sch_mon_from = $request->rdn_sch_mon_from;
        $link_work->rdn_sch_tue_from = $request->rdn_sch_tue_from;
        $link_work->rdn_sch_wed_from = $request->rdn_sch_wed_from;
        $link_work->rdn_sch_thu_from = $request->rdn_sch_thu_from;
        $link_work->rdn_sch_fri_from = $request->rdn_sch_fri_from;
        $link_work->rdn_sch_sat_to = $request->rdn_sch_sat_to;
        $link_work->rdn_sch_sun_to = $request->rdn_sch_sun_to;
        $link_work->rdn_sch_mon_to = $request->rdn_sch_mon_to;
        $link_work->rdn_sch_tue_to = $request->rdn_sch_tue_to;
        $link_work->rdn_sch_wed_to = $request->rdn_sch_wed_to;
        $link_work->rdn_sch_thu_to = $request->rdn_sch_thu_to;
        $link_work->rdn_sch_fri_to = $request->rdn_sch_fri_to;

        $link_work->pri_link_type = $request->pri_upstream_link_type;
        $link_work->rdn_link_type = $request->rdn_upstream_link_type;

        $link_work->pri_source_location = $request->upstream_pri_source_location;
        $link_work->pri_destination_location = $request->upstream_pri_destination_location;
        $link_work->pri_link_provider = $request->upstream_pri_link_provider;
        $link_work->rdn_source_location = $request->upstream_rdn_source_location;
        $link_work->rdn_destination_location = $request->upstream_rdn_destination_location;
        $link_work->rdn_link_provider = $request->upstream_rdn_link_provider;

        $link_work->pri_bw_type = $request->upstream_pri_bw_type;
        $link_work->rdn_bw_type = $request->upstream_rdn_bw_type;

        $link_work->save();

        if(count($request->upstream_device) || count($request->upstream_interface) || count($request->upstream_mrtg) || count($request->upstream_remarks)) {
            for($j=0; $j<count($request->upstream_device); $j++) {
                $table_two = new Upstreaminternet;
                $table_two->service_data_id = $request->service_data_id;
                $table_two->customer_id = $request->customer_id;
                $table_two->service_id = $request->service_id;
                $table_two->device = $request->upstream_device[$j];
                $table_two->interface = $request->upstream_interface[$j];
                $table_two->mrtg = $request->upstream_mrtg[$j];
                $table_two->remarks = $request->upstream_remarks[$j];
                $table_two->save();
            }
        }

        if($request->upstream_stage_link != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->upstream_stage_link]);
        }

        $data = "<h4>Link Information Inserted Successfully</h4>";
        echo $data;
        exit;

    }
    // end code for upstream-internet client ---------------------

    // code for backbone-feed client
    public function backbone_feed_primary_phase(Request $request) {

        $year = date("y");
        $number = Customerdata::where('area_code', $request->backbone_feed_area_code)->get();
        $number = count($number)+1;
        $custom_id = "MN".$request->backbone_feed_area_code.$year.sprintf("%04d", $number);

        $cus_data = new Customerdata;

        $cus_data->client_id = $custom_id;
        $cus_data->service_name = 'backbone-feed';
        $cus_data->date = $request->backbone_feed_date;
        $cus_data->client_name = $request->backbone_feed_client_name;
        $cus_data->area_code = $request->backbone_feed_area_code;
        $cus_data->service_type = $request->backbone_feed_service_type;
        
        $cus_data->ert = $request->backbone_feed_ert;
        $cus_data->address = $request->backbone_feed_address;
        $cus_data->imp_supervisor = $request->backbone_feed_imp_supervisor;
        $cus_data->design_supervisor = $request->backbone_feed_design_supervisor;
        $cus_data->assign = $request->backbone_feed_assign;
        $cus_data->contact_person_1 = $request->backbone_feed_contact_1;
        $cus_data->contact_person_2 = $request->backbone_feed_contact_2;
        $cus_data->contact_person_3 = $request->backbone_feed_contact_3;
        $cus_data->contact_person_4 = $request->backbone_feed_contact_4;
        $cus_data->contact_person_5 = $request->backbone_feed_contact_5;
        $cus_data->contact_person_6 = $request->backbone_feed_contact_6;
        $cus_data->phone_1 = $request->backbone_feed_phone_1;
        $cus_data->phone_2 = $request->backbone_feed_phone_2;
        $cus_data->phone_3 = $request->backbone_feed_phone_3;
        $cus_data->phone_4 = $request->backbone_feed_phone_4;
        $cus_data->phone_5 = $request->backbone_feed_phone_5;
        $cus_data->phone_6 = $request->backbone_feed_phone_6;
        $cus_data->email_1 = $request->backbone_feed_email_1;
        $cus_data->email_2 = $request->backbone_feed_email_2;
        $cus_data->email_3 = $request->backbone_feed_email_3;
        $cus_data->email_4 = $request->backbone_feed_email_4;
        $cus_data->email_5 = $request->backbone_feed_email_5;
        $cus_data->email_6 = $request->backbone_feed_email_6;
        $cus_data->current_stage = "Primary";
        $cus_data->primary_contact = $request->backbone_feed_primary_contact;

        $cus_data->district = $request->district;
        $cus_data->created_by = Auth::user()->name;
        $cus_data->save();

        // insert data to the service data
        $service_data = new ServiceData;
        $service_data->customer_id = $cus_data->id;
        $service_data->service_id = $request->service_id;
        $service_data->created_by = Auth::user()->name;
        $service_data->created_at = date("Y-m-d");
        $service_data->status = 1;
        $service_data->save();

        // $data = "<h4>Client added to the primary phase successfully</h4>";
        return Response::json(array('success'=>true, 'last_insert_id'=>$cus_data->id, 'service_data_id'=>$service_data->id), 200);
        // echo $data;
        exit;

    }

    public function backbone_feed_design_phase(Request $request) {

        $design_phase = new DesignWork;

        $design_phase->service_data_id = $request->service_data_id;
        $design_phase->customer_id = $request->customer_id;
        $design_phase->service_id = $request->service_id;
        $design_phase->pri_pop_name = $request->backbone_feed_pop_name;
        $design_phase->pri_device_name = $request->backbone_feed_device_name;
        $design_phase->pri_sw_port = $request->backbone_feed_pri_sw_port;
        $design_phase->pri_design_etr = $request->backbone_feed_pri_design_etr;
        $design_phase->pri_design_assign = $request->backbone_feed_pri_design_assign;
        $design_phase->pri_design_remarks = $request->backbone_feed_pri_design_remarks;
        $design_phase->pri_attachment = $request->backbone_feed_attachment;

        $design_phase->rdn_pop_name = $request->backbone_feed_rdn_pop_name;
        $design_phase->rdn_device_name = $request->backbone_feed_rdn_device_name;
        $design_phase->rdn_sw_port = $request->backbone_feed_rdn_sw_port;
        $design_phase->rdn_design_etr = $request->backbone_feed_rdn_design_etr;
        $design_phase->rdn_design_assign = $request->backbone_feed_rdn_design_assign;
        $design_phase->rdn_design_remarks = $request->backbone_feed_rdn_design_remarks;
        $design_phase->rdn_attachment = $request->backbone_feed_rdn_attachment;

        $design_phase->pri_device_ip = $request->backbone_feed_pri_sw_ip;
        $design_phase->rdn_device_ip = $request->backbone_feed_rdn_sw_ip;

        $design_phase->save();

        if($request->backbone_feed_stage_design != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->backbone_feed_stage_design]);
        }

        $data = "<h4>Client added to the design phase successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }

    public function backbone_feed_link_phase(Request $request) {

        $link_work = new LinkInformation;

        $link_work->service_data_id = $request->service_data_id;
        $link_work->customer_id = $request->customer_id;
        $link_work->service_id = $request->service_id;
        $link_work->pri_cfg_attachment = $request->backbone_feed_cfg_attachment;
        $link_work->pri_ip = $request->backbone_feed_pri_ip;
        $link_work->pri_sm = $request->backbone_feed_pri_sm;
        $link_work->pri_gw = $request->backbone_feed_pri_gw;
        $link_work->pri_valid_id = $request->backbone_feed_pri_valid_id;
        $link_work->pri_bw = $request->backbone_feed_pri_bw;
        $link_work->pri_routed_ip = $request->backbone_feed_pri_routed_ip;
        $link_work->pri_cp_ip = $request->backbone_feed_pri_cp_ip;
        $link_work->pri_radio_slave_ip = $request->backbone_feed_pri_radio_slave_ip;
        $link_work->pri_radio_master_ip = $request->backbone_feed_pri_radio_master_ip;
        $link_work->pri_host_group = $request->backbone_feed_pri_host_group;
        $link_work->pri_monitoring_ip = $request->backbone_feed_pri_monitoring_ip;
        $link_work->pri_link_work_assign = $request->backbone_feed_pri_link_work_assign;
        $link_work->pri_link_imp_supervisor = $request->backbone_feed_pri_link_imp_supervisor;
        $link_work->pri_link_work_ert = $request->backbone_feed_pri_link_work_ert;
        $link_work->pri_link_tec_supervisor = $request->backbone_feed_pri_link_tec_supervisor;
        $link_work->pri_link_remarks = $request->backbone_feed_pri_link_remarks;
        $link_work->pri_ac_status = $request->backbone_feed_pri_ac_status;
        $link_work->pri_signature_tec = $request->backbone_feed_pri_signature_tec;
        $link_work->pri_signature_imp = $request->backbone_feed_pri_signature_imp;
        $link_work->pri_link_work_assign_2 = $request->backbone_feed_pri_link_work_assign_2;
        $link_work->pri_commissioning_date = $request->backbone_feed_pri_commissioning_date;
        $link_work->pri_signature_design = $request->backbone_feed_pri_signature_design;
        $link_work->pri_signature_unit_head = $request->backbone_feed_pri_signature_unit_head;
        $link_work->pri_link_monitoring = $request->backbone_feed_pri_link_monitoring;
        $link_work->pri_sch_sat_from = $request->pri_sch_sat_from;
        $link_work->pri_sch_sun_from = $request->pri_sch_sun_from;
        $link_work->pri_sch_mon_from = $request->pri_sch_mon_from;
        $link_work->pri_sch_tue_from = $request->pri_sch_tue_from;
        $link_work->pri_sch_wed_from = $request->pri_sch_wed_from;
        $link_work->pri_sch_thu_from = $request->pri_sch_thu_from;
        $link_work->pri_sch_fri_from = $request->pri_sch_fri_from;
        $link_work->pri_sch_sat_to = $request->pri_sch_sat_to;
        $link_work->pri_sch_sun_to = $request->pri_sch_sun_to;
        $link_work->pri_sch_mon_to = $request->pri_sch_mon_to;
        $link_work->pri_sch_tue_to = $request->pri_sch_tue_to;
        $link_work->pri_sch_wed_to = $request->pri_sch_wed_to;
        $link_work->pri_sch_thu_to = $request->pri_sch_thu_to;
        $link_work->pri_sch_fri_to = $request->pri_sch_fri_to;

        $link_work->rdn_cfg_attachment = $request->backbone_feed_cfg_attachment_2;
        $link_work->rdn_ip = $request->backbone_feed_rdn_ip;
        $link_work->rdn_sm = $request->backbone_feed_rdn_sm;
        $link_work->rdn_gw = $request->backbone_feed_rdn_gw;
        $link_work->rdn_valid_id = $request->backbone_feed_rdn_valid_id;
        $link_work->rdn_bw = $request->backbone_feed_rdn_bw;
        $link_work->rdn_routed_ip = $request->backbone_feed_rdn_routed_ip;
        $link_work->rdn_cp_ip = $request->backbone_feed_rdn_cp_ip;
        $link_work->rdn_radio_slave_ip = $request->backbone_feed_rdn_radio_slave_ip;
        $link_work->rdn_radio_master_ip = $request->backbone_feed_rdn_radio_master_ip;
        $link_work->rdn_host_group = $request->backbone_feed_rdn_host_group;
        $link_work->rdn_monitoring_ip = $request->backbone_feed_rdn_monitoring_ip;
        $link_work->rdn_link_work_assign = $request->backbone_feed_rdn_link_work_assign;
        $link_work->rdn_link_imp_supervisor = $request->backbone_feed_rdn_link_imp_supervisor;
        $link_work->rdn_link_work_ert = $request->backbone_feed_rdn_link_work_ert;
        $link_work->rdn_link_tec_supervisor = $request->backbone_feed_rdn_link_tec_supervisor;
        $link_work->rdn_link_remarks = $request->backbone_feed_rdn_link_remarks;
        $link_work->rdn_ac_status = $request->backbone_feed_rdn_ac_status;
        $link_work->rdn_signature_tec = $request->backbone_feed_rdn_signature_tec;
        $link_work->rdn_signature_imp = $request->backbone_feed_rdn_signature_imp;
        $link_work->rdn_link_work_assign_2 = $request->backbone_feed_rdn_link_work_assign_2;
        $link_work->rdn_commissioning_date = $request->backbone_feed_rdn_commissioning_date;
        $link_work->rdn_signature_design = $request->backbone_feed_rdn_signature_design;
        $link_work->rdn_signature_unit_head = $request->backbone_feed_rdn_signature_unit_head;
        $link_work->rdn_link_monitoring = $request->backbone_feed_rdn_link_monitoring;
        $link_work->rdn_sch_sat_from = $request->rdn_sch_sat_from;
        $link_work->rdn_sch_sun_from = $request->rdn_sch_sun_from;
        $link_work->rdn_sch_mon_from = $request->rdn_sch_mon_from;
        $link_work->rdn_sch_tue_from = $request->rdn_sch_tue_from;
        $link_work->rdn_sch_wed_from = $request->rdn_sch_wed_from;
        $link_work->rdn_sch_thu_from = $request->rdn_sch_thu_from;
        $link_work->rdn_sch_fri_from = $request->rdn_sch_fri_from;
        $link_work->rdn_sch_sat_to = $request->rdn_sch_sat_to;
        $link_work->rdn_sch_sun_to = $request->rdn_sch_sun_to;
        $link_work->rdn_sch_mon_to = $request->rdn_sch_mon_to;
        $link_work->rdn_sch_tue_to = $request->rdn_sch_tue_to;
        $link_work->rdn_sch_wed_to = $request->rdn_sch_wed_to;
        $link_work->rdn_sch_thu_to = $request->rdn_sch_thu_to;
        $link_work->rdn_sch_fri_to = $request->rdn_sch_fri_to;

        $link_work->pri_link_type = $request->pri_backbone_feed_link_type;
        $link_work->rdn_link_type = $request->rdn_backbone_feed_link_type;

        $link_work->pri_source_location = $request->backbone_feed_pri_source_location;
        $link_work->pri_destination_location = $request->backbone_feed_pri_destination_location;
        $link_work->pri_link_provider = $request->backbone_feed_pri_link_provider;
        $link_work->rdn_source_location = $request->backbone_feed_rdn_source_location;
        $link_work->rdn_destination_location = $request->backbone_feed_rdn_destination_location;
        $link_work->rdn_link_provider = $request->backbone_feed_rdn_link_provider;

        $link_work->pri_bw_type = $request->backbone_feed_pri_bw_type;
        $link_work->rdn_bw_type = $request->backbone_feed_rdn_bw_type;

        $link_work->save();

        if($request->backbone_feed_stage_link != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->backbone_feed_stage_link]);
        }

        $data = "<h4>Link Information Inserted Successfully</h4>";
        echo $data;
        exit;

    }
    // end code for backbone-feed client ---------------------

    // code for backbone-uplink client
    public function backbone_uplink_primary_phase(Request $request) {

        $year = date("y");
        $number = Customerdata::where('area_code', $request->backbone_uplink_area_code)->get();
        $number = count($number)+1;
        $custom_id = "MN".$request->backbone_uplink_area_code.$year.sprintf("%04d", $number);

        $cus_data = new Customerdata;

        $cus_data->client_id = $custom_id;
        $cus_data->service_name = 'backbone-feed';
        $cus_data->date = $request->backbone_uplink_date;
        $cus_data->client_name = $request->backbone_uplink_client_name;
        $cus_data->area_code = $request->backbone_uplink_area_code;
        $cus_data->service_type = $request->backbone_uplink_service_type;
        
        $cus_data->ert = $request->backbone_uplink_ert;
        $cus_data->address = $request->backbone_uplink_address;
        $cus_data->imp_supervisor = $request->backbone_uplink_imp_supervisor;
        $cus_data->design_supervisor = $request->backbone_uplink_design_supervisor;
        $cus_data->assign = $request->backbone_uplink_assign;
        $cus_data->contact_person_1 = $request->backbone_uplink_contact_1;
        $cus_data->contact_person_2 = $request->backbone_uplink_contact_2;
        $cus_data->contact_person_3 = $request->backbone_uplink_contact_3;
        $cus_data->contact_person_4 = $request->backbone_uplink_contact_4;
        $cus_data->contact_person_5 = $request->backbone_uplink_contact_5;
        $cus_data->contact_person_6 = $request->backbone_uplink_contact_6;
        $cus_data->phone_1 = $request->backbone_uplink_phone_1;
        $cus_data->phone_2 = $request->backbone_uplink_phone_2;
        $cus_data->phone_3 = $request->backbone_uplink_phone_3;
        $cus_data->phone_4 = $request->backbone_uplink_phone_4;
        $cus_data->phone_5 = $request->backbone_uplink_phone_5;
        $cus_data->phone_6 = $request->backbone_uplink_phone_6;
        $cus_data->email_1 = $request->backbone_uplink_email_1;
        $cus_data->email_2 = $request->backbone_uplink_email_2;
        $cus_data->email_3 = $request->backbone_uplink_email_3;
        $cus_data->email_4 = $request->backbone_uplink_email_4;
        $cus_data->email_5 = $request->backbone_uplink_email_5;
        $cus_data->email_6 = $request->backbone_uplink_email_6;
        $cus_data->current_stage = "Primary";
        $cus_data->primary_contact = $request->backbone_uplink_primary_contact;

        $cus_data->district = $request->district;
        $cus_data->created_by = Auth::user()->name;
        $cus_data->save();

        // insert data to the service data
        $service_data = new ServiceData;
        $service_data->customer_id = $cus_data->id;
        $service_data->service_id = $request->service_id;
        $service_data->created_by = Auth::user()->name;
        $service_data->created_at = date("Y-m-d");
        $service_data->status = 1;
        $service_data->save();

        // $data = "<h4>Client added to the primary phase successfully</h4>";
        return Response::json(array('success'=>true, 'last_insert_id'=>$cus_data->id, 'service_data_id'=>$service_data->id), 200);
        // echo $data;
        exit;

    }

    public function backbone_uplink_design_phase(Request $request) {

        $design_phase = new DesignWork;

        $design_phase->service_data_id = $request->service_data_id;
        $design_phase->customer_id = $request->customer_id;
        $design_phase->service_id = $request->service_id;
        $design_phase->pri_pop_name = $request->backbone_uplink_pop_name;
        $design_phase->pri_device_name = $request->backbone_uplink_device_name;
        $design_phase->pri_sw_port = $request->backbone_uplink_pri_sw_port;
        $design_phase->pri_design_etr = $request->backbone_uplink_pri_design_etr;
        $design_phase->pri_design_assign = $request->backbone_uplink_pri_design_assign;
        $design_phase->pri_design_remarks = $request->backbone_uplink_pri_design_remarks;
        $design_phase->pri_attachment = $request->backbone_uplink_attachment;

        $design_phase->rdn_pop_name = $request->backbone_uplink_rdn_pop_name;
        $design_phase->rdn_device_name = $request->backbone_uplink_rdn_device_name;
        $design_phase->rdn_sw_port = $request->backbone_uplink_rdn_sw_port;
        $design_phase->rdn_design_etr = $request->backbone_uplink_rdn_design_etr;
        $design_phase->rdn_design_assign = $request->backbone_uplink_rdn_design_assign;
        $design_phase->rdn_design_remarks = $request->backbone_uplink_rdn_design_remarks;
        $design_phase->rdn_attachment = $request->backbone_uplink_rdn_attachment;

        $design_phase->pri_device_ip = $request->backbone_uplink_pri_sw_ip;
        $design_phase->rdn_device_ip = $request->backbone_uplink_rdn_sw_ip;

        $design_phase->save();

        if($request->backbone_uplink_stage_design != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->backbone_uplink_stage_design]);
        }

        $data = "<h4>Client added to the design phase successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }

    public function backbone_uplink_link_phase(Request $request) {

        $link_work = new LinkInformation;

        $link_work->service_data_id = $request->service_data_id;
        $link_work->customer_id = $request->customer_id;
        $link_work->service_id = $request->service_id;
        $link_work->pri_cfg_attachment = $request->backbone_uplink_cfg_attachment;
        $link_work->pri_ip = $request->backbone_uplink_pri_ip;
        $link_work->pri_sm = $request->backbone_uplink_pri_sm;
        $link_work->pri_gw = $request->backbone_uplink_pri_gw;
        $link_work->pri_valid_id = $request->backbone_uplink_pri_valid_id;
        $link_work->pri_bw = $request->backbone_uplink_pri_bw;
        $link_work->pri_routed_ip = $request->backbone_uplink_pri_routed_ip;
        $link_work->pri_cp_ip = $request->backbone_uplink_pri_cp_ip;
        $link_work->pri_radio_slave_ip = $request->backbone_uplink_pri_radio_slave_ip;
        $link_work->pri_radio_master_ip = $request->backbone_uplink_pri_radio_master_ip;
        $link_work->pri_host_group = $request->backbone_uplink_pri_host_group;
        $link_work->pri_monitoring_ip = $request->backbone_uplink_pri_monitoring_ip;
        $link_work->pri_link_work_assign = $request->backbone_uplink_pri_link_work_assign;
        $link_work->pri_link_imp_supervisor = $request->backbone_uplink_pri_link_imp_supervisor;
        $link_work->pri_link_work_ert = $request->backbone_uplink_pri_link_work_ert;
        $link_work->pri_link_tec_supervisor = $request->backbone_uplink_pri_link_tec_supervisor;
        $link_work->pri_link_remarks = $request->backbone_uplink_pri_link_remarks;
        $link_work->pri_ac_status = $request->backbone_uplink_pri_ac_status;
        $link_work->pri_signature_tec = $request->backbone_uplink_pri_signature_tec;
        $link_work->pri_signature_imp = $request->backbone_uplink_pri_signature_imp;
        $link_work->pri_link_work_assign_2 = $request->backbone_uplink_pri_link_work_assign_2;
        $link_work->pri_commissioning_date = $request->backbone_uplink_pri_commissioning_date;
        $link_work->pri_signature_design = $request->backbone_uplink_pri_signature_design;
        $link_work->pri_signature_unit_head = $request->backbone_uplink_pri_signature_unit_head;
        $link_work->pri_link_monitoring = $request->backbone_uplink_pri_link_monitoring;
        $link_work->pri_sch_sat_from = $request->pri_sch_sat_from;
        $link_work->pri_sch_sun_from = $request->pri_sch_sun_from;
        $link_work->pri_sch_mon_from = $request->pri_sch_mon_from;
        $link_work->pri_sch_tue_from = $request->pri_sch_tue_from;
        $link_work->pri_sch_wed_from = $request->pri_sch_wed_from;
        $link_work->pri_sch_thu_from = $request->pri_sch_thu_from;
        $link_work->pri_sch_fri_from = $request->pri_sch_fri_from;
        $link_work->pri_sch_sat_to = $request->pri_sch_sat_to;
        $link_work->pri_sch_sun_to = $request->pri_sch_sun_to;
        $link_work->pri_sch_mon_to = $request->pri_sch_mon_to;
        $link_work->pri_sch_tue_to = $request->pri_sch_tue_to;
        $link_work->pri_sch_wed_to = $request->pri_sch_wed_to;
        $link_work->pri_sch_thu_to = $request->pri_sch_thu_to;
        $link_work->pri_sch_fri_to = $request->pri_sch_fri_to;

        $link_work->rdn_cfg_attachment = $request->backbone_uplink_cfg_attachment_2;
        $link_work->rdn_ip = $request->backbone_uplink_rdn_ip;
        $link_work->rdn_sm = $request->backbone_uplink_rdn_sm;
        $link_work->rdn_gw = $request->backbone_uplink_rdn_gw;
        $link_work->rdn_valid_id = $request->backbone_uplink_rdn_valid_id;
        $link_work->rdn_bw = $request->backbone_uplink_rdn_bw;
        $link_work->rdn_routed_ip = $request->backbone_uplink_rdn_routed_ip;
        $link_work->rdn_cp_ip = $request->backbone_uplink_rdn_cp_ip;
        $link_work->rdn_radio_slave_ip = $request->backbone_uplink_rdn_radio_slave_ip;
        $link_work->rdn_radio_master_ip = $request->backbone_uplink_rdn_radio_master_ip;
        $link_work->rdn_host_group = $request->backbone_uplink_rdn_host_group;
        $link_work->rdn_monitoring_ip = $request->backbone_uplink_rdn_monitoring_ip;
        $link_work->rdn_link_work_assign = $request->backbone_uplink_rdn_link_work_assign;
        $link_work->rdn_link_imp_supervisor = $request->backbone_uplink_rdn_link_imp_supervisor;
        $link_work->rdn_link_work_ert = $request->backbone_uplink_rdn_link_work_ert;
        $link_work->rdn_link_tec_supervisor = $request->backbone_uplink_rdn_link_tec_supervisor;
        $link_work->rdn_link_remarks = $request->backbone_uplink_rdn_link_remarks;
        $link_work->rdn_ac_status = $request->backbone_uplink_rdn_ac_status;
        $link_work->rdn_signature_tec = $request->backbone_uplink_rdn_signature_tec;
        $link_work->rdn_signature_imp = $request->backbone_uplink_rdn_signature_imp;
        $link_work->rdn_link_work_assign_2 = $request->backbone_uplink_rdn_link_work_assign_2;
        $link_work->rdn_commissioning_date = $request->backbone_uplink_rdn_commissioning_date;
        $link_work->rdn_signature_design = $request->backbone_uplink_rdn_signature_design;
        $link_work->rdn_signature_unit_head = $request->backbone_uplink_rdn_signature_unit_head;
        $link_work->rdn_link_monitoring = $request->backbone_uplink_rdn_link_monitoring;
        $link_work->rdn_sch_sat_from = $request->rdn_sch_sat_from;
        $link_work->rdn_sch_sun_from = $request->rdn_sch_sun_from;
        $link_work->rdn_sch_mon_from = $request->rdn_sch_mon_from;
        $link_work->rdn_sch_tue_from = $request->rdn_sch_tue_from;
        $link_work->rdn_sch_wed_from = $request->rdn_sch_wed_from;
        $link_work->rdn_sch_thu_from = $request->rdn_sch_thu_from;
        $link_work->rdn_sch_fri_from = $request->rdn_sch_fri_from;
        $link_work->rdn_sch_sat_to = $request->rdn_sch_sat_to;
        $link_work->rdn_sch_sun_to = $request->rdn_sch_sun_to;
        $link_work->rdn_sch_mon_to = $request->rdn_sch_mon_to;
        $link_work->rdn_sch_tue_to = $request->rdn_sch_tue_to;
        $link_work->rdn_sch_wed_to = $request->rdn_sch_wed_to;
        $link_work->rdn_sch_thu_to = $request->rdn_sch_thu_to;
        $link_work->rdn_sch_fri_to = $request->rdn_sch_fri_to;

        $link_work->pri_link_type = $request->pri_backbone_uplink_link_type;
        $link_work->rdn_link_type = $request->rdn_backbone_uplink_link_type;

        $link_work->pri_source_location = $request->backbone_uplink_pri_source_location;
        $link_work->pri_destination_location = $request->backbone_uplink_pri_destination_location;
        $link_work->pri_link_provider = $request->backbone_uplink_pri_link_provider;
        $link_work->rdn_source_location = $request->backbone_uplink_rdn_source_location;
        $link_work->rdn_destination_location = $request->backbone_uplink_rdn_destination_location;
        $link_work->rdn_link_provider = $request->backbone_uplink_rdn_link_provider;

        $link_work->pri_bw_type = $request->backbone_uplink_pri_bw_type;
        $link_work->rdn_bw_type = $request->backbone_uplink_rdn_bw_type;

        $link_work->save();

        if($request->backbone_uplink_stage_link != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->backbone_uplink_stage_link]);
        }

        $data = "<h4>Link Information Inserted Successfully</h4>";
        echo $data;
        exit;

    }
    // end code for backbone-uplink client ---------------------


    // code for ipt client
    public function ipt_primary_phase(Request $request) {

        $year = date("y");
        $number = Customerdata::where('area_code', $request->ipt_area_code)->get();
        $number = count($number)+1;
        $custom_id = "MN".$request->ipt_area_code.$year.sprintf("%04d", $number);

        $cus_data = new Customerdata;

        $cus_data->client_id = $custom_id;
        $cus_data->service_name = 'IPT';
        $cus_data->date = $request->ipt_date;
        $cus_data->advice_no = $request->ipt_advice_no;
        $cus_data->client_name = $request->ipt_client_name;
        $cus_data->area_code = $request->ipt_area_code;
        $cus_data->service_type = $request->ipt_service_type;
        
        $cus_data->ert = $request->ipt_ert;
        $cus_data->branch = $request->ipt_branch;
        $cus_data->address = $request->ipt_address;
        $cus_data->imp_supervisor = $request->ipt_imp_supervisor;
        $cus_data->design_supervisor = $request->ipt_design_supervisor;
        $cus_data->assign = $request->ipt_assign;
        $cus_data->contact_person_1 = $request->ipt_contact_1;
        $cus_data->contact_person_2 = $request->ipt_contact_2;
        $cus_data->contact_person_3 = $request->ipt_contact_3;
        $cus_data->contact_person_4 = $request->ipt_contact_4;
        $cus_data->contact_person_5 = $request->ipt_contact_5;
        $cus_data->contact_person_6 = $request->ipt_contact_6;
        $cus_data->phone_1 = $request->ipt_phone_1;
        $cus_data->phone_2 = $request->ipt_phone_2;
        $cus_data->phone_3 = $request->ipt_phone_3;
        $cus_data->phone_4 = $request->ipt_phone_4;
        $cus_data->phone_5 = $request->ipt_phone_5;
        $cus_data->phone_6 = $request->ipt_phone_6;
        $cus_data->email_1 = $request->ipt_email_1;
        $cus_data->email_2 = $request->ipt_email_2;
        $cus_data->email_3 = $request->ipt_email_3;
        $cus_data->email_4 = $request->ipt_email_4;
        $cus_data->email_5 = $request->ipt_email_5;
        $cus_data->email_6 = $request->ipt_email_6;
        $cus_data->current_stage = "Primary";
        $cus_data->marketing_person = $request->ipt_marketing_person;
        $cus_data->primary_contact = $request->ipt_primary_contact;

        $cus_data->district = $request->district;
        $cus_data->created_by = Auth::user()->name;
        $cus_data->save();

        // insert data to the service data
        $service_data = new ServiceData;
        $service_data->customer_id = $cus_data->id;
        $service_data->service_id = $request->service_id;
        $service_data->created_by = Auth::user()->name;
        $service_data->created_at = date("Y-m-d");
        $service_data->status = 1;
        $service_data->save();

        // $data = "<h4>Client added to the primary phase successfully</h4>";
        return Response::json(array('success'=>true, 'last_insert_id'=>$cus_data->id, 'service_data_id'=>$service_data->id), 200);
        // echo $data;
        exit;

    }

    public function ipt_design_phase(Request $request) {

        $design_phase = new DesignWork;

        $design_phase->service_data_id = $request->service_data_id;
        $design_phase->customer_id = $request->customer_id;
        $design_phase->service_id = $request->service_id;
        $design_phase->pri_pop_name = $request->ipt_pop_name;
        $design_phase->pri_device_name = $request->ipt_device_name;
        $design_phase->pri_sw_port = $request->ipt_pri_sw_port;
        $design_phase->pri_tx_rx_type = $request->ipt_pri_tx_rx_type;
        $design_phase->pri_fibar_plan = $request->ipt_pri_fibar_plan;
        $design_phase->pri_existing_fiber = $request->ipt_pri_existing_fiber;
        $design_phase->pri_existing_fibar_details = $request->ipt_pri_existing_fibar_details;
        $design_phase->pri_implement_as_design = $request->ipt_pri_implement_as_design;
        $design_phase->pri_design_etr = $request->ipt_pri_design_etr;
        $design_phase->pri_design_assign = $request->ipt_pri_design_assign;
        $design_phase->pri_design_remarks = $request->ipt_pri_design_remarks;
        $design_phase->pri_attachment = $request->ipt_attachment;

        $design_phase->rdn_pop_name = $request->ipt_rdn_pop_name;
        $design_phase->rdn_device_name = $request->ipt_rdn_device_name;
        $design_phase->rdn_sw_port = $request->ipt_rdn_sw_port;
        $design_phase->rdn_tx_rx_type = $request->ipt_rdn_tx_rx_type;
        $design_phase->rdn_fibar_plan = $request->ipt_rdn_fibar_plan;
        $design_phase->rdn_existing_fiber = $request->ipt_rdn_existing_fiber;
        $design_phase->rdn_existing_fibar_details = $request->ipt_rdn_existing_fibar_details;
        $design_phase->rdn_implement_as_design = $request->ipt_rdn_implement_as_design;
        $design_phase->rdn_design_etr = $request->ipt_rdn_design_etr;
        $design_phase->rdn_design_assign = $request->ipt_rdn_design_assign;
        $design_phase->rdn_design_remarks = $request->ipt_rdn_design_remarks;
        $design_phase->rdn_attachment = $request->ipt_rdn_attachment;

        $design_phase->pri_device_ip = $request->ipt_pri_sw_ip;
        $design_phase->rdn_device_ip = $request->ipt_rdn_sw_ip;

        $design_phase->save();

        if($request->ipt_stage_design != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->ipt_stage_design]);
        }

        $data = "<h4>Client added to the design phase successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }

    public function ipt_cable_phase(Request $request) {

        $cable_phase = new CableWork;

        $cable_phase->service_data_id = $request->service_data_id;
        $cable_phase->customer_id = $request->customer_id;
        $cable_phase->service_id = $request->service_id;
        $cable_phase->pri_fiber_core = $request->ipt_pri_fiber_core;
        $cable_phase->pri_core_length = $request->ipt_pri_core_length;
        $cable_phase->pri_cable_reading = $request->ipt_pri_cable_reading;
        $cable_phase->pri_cable_work_ert = $request->ipt_pri_cable_work_ert;
        $cable_phase->pri_cable_work_done_by = $request->ipt_pri_cable_work_done_by;
        $cable_phase->pri_supervised_by = $request->ipt_pri_supervised_by;
        $cable_phase->pri_cable_work_assign = $request->ipt_pri_cable_work_assign;

        $cable_phase->rdn_fiber_core = $request->ipt_rdn_fiber_core;
        $cable_phase->rdn_core_length = $request->ipt_rdn_core_length;
        $cable_phase->rdn_cable_reading = $request->ipt_rdn_cable_reading;
        $cable_phase->rdn_cable_work_ert = $request->ipt_rdn_cable_work_ert;
        $cable_phase->rdn_cable_work_done_by = $request->ipt_rdn_cable_work_done_by;
        $cable_phase->rdn_supervised_by = $request->ipt_rdn_supervised_by;
        $cable_phase->rdn_cable_work_assign = $request->ipt_rdn_cable_work_assign;
        
        $cable_phase->save();

        if($request->ipt_stage_cable != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->ipt_stage_cable]);
        }

        $data = "<h4>Cable Work Data Inserted Successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }

    public function ipt_fusion_phase(Request $request) {

        $fusion_work = new FusionWork;

        $fusion_work->service_data_id = $request->service_data_id;
        $fusion_work->customer_id = $request->customer_id;
        $fusion_work->service_id = $request->service_id;
        $fusion_work->pri_fpc_tag = $request->ipt_pri_fpc_tag;
        $fusion_work->pri_utp_tag = $request->ipt_pri_utp_tag;
        $fusion_work->pri_ifc_nos = $request->ipt_pri_ifc_nos;
        $fusion_work->pri_dist_boom_cable = $request->ipt_pri_dist_boom_cable;
        $fusion_work->pri_dbx_fusion_by = $request->ipt_pri_dbx_fusion_by;
        $fusion_work->pri_cp_fusion_by = $request->ipt_pri_cp_fusion_by;
        $fusion_work->pri_other_fusion_by = $request->ipt_pri_other_fusion_by;
        $fusion_work->pri_fusion_work_ert = $request->ipt_pri_fusion_work_ert;
        $fusion_work->pri_fusion_imp_supervisior = $request->ipt_pri_fusion_imp_supervisior;
        $fusion_work->pri_fusion_tec_supervisor = $request->ipt_pri_fusion_tec_supervisor;
        $fusion_work->pri_fusion_work_assign = $request->ipt_pri_fusion_work_assign;
        $fusion_work->pri_dist_boom_cable_details = $request->ipt_pri_dist_boom_cable_details;
        $fusion_work->pri_device_name_1 = $request->ipt_device_name_1;
        $fusion_work->pri_device_name_2 = $request->ipt_device_name_2;
        $fusion_work->pri_device_name_3 = $request->ipt_device_name_3;
        $fusion_work->pri_device_name_4 = $request->ipt_device_name_4;
        $fusion_work->pri_device_model_1 = $request->ipt_device_model_1;
        $fusion_work->pri_device_model_2 = $request->ipt_device_model_2;
        $fusion_work->pri_device_model_3 = $request->ipt_device_model_3;
        $fusion_work->pri_device_model_4 = $request->ipt_device_model_4;

        $fusion_work->rdn_fpc_tag = $request->ipt_rdn_fpc_tag;
        $fusion_work->rdn_utp_tag = $request->ipt_rdn_utp_tag;
        $fusion_work->rdn_ifc_nos = $request->ipt_rdn_ifc_nos;
        $fusion_work->rdn_dist_boom_cable = $request->ipt_rdn_dist_boom_cable;
        $fusion_work->rdn_dbx_fusion_by = $request->ipt_rdn_dbx_fusion_by;
        $fusion_work->rdn_cp_fusion_by = $request->ipt_rdn_cp_fusion_by;
        $fusion_work->rdn_other_fusion_by = $request->ipt_rdn_other_fusion_by;
        $fusion_work->rdn_fusion_work_ert = $request->ipt_rdn_fusion_work_ert;
        $fusion_work->rdn_fusion_imp_supervisior = $request->ipt_rdn_fusion_imp_supervisior;
        $fusion_work->rdn_fusion_tec_supervisor = $request->ipt_rdn_fusion_tec_supervisor;
        $fusion_work->rdn_fusion_work_assign = $request->ipt_rdn_fusion_work_assign;
        $fusion_work->rdn_dist_boom_cable_details = $request->ipt_rdn_dist_boom_cable_details;
        $fusion_work->rdn_device_name_1 = $request->ipt_device_name_5;
        $fusion_work->rdn_device_name_2 = $request->ipt_device_name_6;
        $fusion_work->rdn_device_name_3 = $request->ipt_device_name_7;
        $fusion_work->rdn_device_name_4 = $request->ipt_device_name_8;
        $fusion_work->rdn_device_model_1 = $request->ipt_device_model_5;
        $fusion_work->rdn_device_model_2 = $request->ipt_device_model_6;
        $fusion_work->rdn_device_model_3 = $request->ipt_device_model_7;
        $fusion_work->rdn_device_model_4 = $request->ipt_device_model_8;
        
        $fusion_work->save();

        if($request->ipt_stage_fusion != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->ipt_stage_fusion]);
        }

        $data = "<h4>Fusion Work Data Inserted Successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }

    public function ipt_link_phase(Request $request) {

        $link_work = new LinkInformation;

        $link_work->service_data_id = $request->service_data_id;
        $link_work->customer_id = $request->customer_id;
        $link_work->service_id = $request->service_id;
        $link_work->pri_cfg_attachment = $request->ipt_cfg_attachment;
        $link_work->pri_ip = $request->ipt_pri_ip;
        $link_work->pri_sm = $request->ipt_pri_sm;
        $link_work->pri_gw = $request->ipt_pri_gw;
        $link_work->pri_valid_id = $request->ipt_pri_valid_id;
        $link_work->pri_bw = $request->ipt_pri_bw;
        $link_work->pri_routed_ip = $request->ipt_pri_routed_ip;
        $link_work->pri_cp_ip = $request->ipt_pri_cp_ip;

        $link_work->pri_hosted_server_ip = $request->ipt_pri_hosted_server_ip;
        $link_work->pri_number_of_channel = $request->ipt_pri_number_of_channel;
        $link_work->pri_number = $request->ipt_pri_number;

        $link_work->pri_radio_slave_ip = $request->ipt_pri_radio_slave_ip;
        $link_work->pri_radio_master_ip = $request->ipt_pri_radio_master_ip;
        $link_work->pri_host_group = $request->ipt_pri_host_group;
        $link_work->pri_monitoring_ip = $request->ipt_pri_monitoring_ip;
        $link_work->pri_link_work_assign = $request->ipt_pri_link_work_assign;
        $link_work->pri_link_imp_supervisor = $request->ipt_pri_link_imp_supervisor;
        $link_work->pri_link_work_ert = $request->ipt_pri_link_work_ert;
        $link_work->pri_link_tec_supervisor = $request->ipt_pri_link_tec_supervisor;
        $link_work->pri_link_remarks = $request->ipt_pri_link_remarks;
        $link_work->pri_ac_status = $request->ipt_pri_ac_status;
        $link_work->pri_signature_tec = $request->ipt_pri_signature_tec;
        $link_work->pri_signature_imp = $request->ipt_pri_signature_imp;
        $link_work->pri_link_work_assign_2 = $request->ipt_pri_link_work_assign_2;
        $link_work->pri_commissioning_date = $request->ipt_pri_commissioning_date;
        $link_work->pri_signature_design = $request->ipt_pri_signature_design;
        $link_work->pri_signature_unit_head = $request->ipt_pri_signature_unit_head;
        $link_work->pri_link_monitoring = $request->ipt_pri_link_monitoring;
        $link_work->pri_sch_sat_from = $request->pri_sch_sat_from;
        $link_work->pri_sch_sun_from = $request->pri_sch_sun_from;
        $link_work->pri_sch_mon_from = $request->pri_sch_mon_from;
        $link_work->pri_sch_tue_from = $request->pri_sch_tue_from;
        $link_work->pri_sch_wed_from = $request->pri_sch_wed_from;
        $link_work->pri_sch_thu_from = $request->pri_sch_thu_from;
        $link_work->pri_sch_fri_from = $request->pri_sch_fri_from;
        $link_work->pri_sch_sat_to = $request->pri_sch_sat_to;
        $link_work->pri_sch_sun_to = $request->pri_sch_sun_to;
        $link_work->pri_sch_mon_to = $request->pri_sch_mon_to;
        $link_work->pri_sch_tue_to = $request->pri_sch_tue_to;
        $link_work->pri_sch_wed_to = $request->pri_sch_wed_to;
        $link_work->pri_sch_thu_to = $request->pri_sch_thu_to;
        $link_work->pri_sch_fri_to = $request->pri_sch_fri_to;

        $link_work->rdn_cfg_attachment = $request->ipt_cfg_attachment_2;
        $link_work->rdn_ip = $request->ipt_rdn_ip;
        $link_work->rdn_sm = $request->ipt_rdn_sm;
        $link_work->rdn_gw = $request->ipt_rdn_gw;
        $link_work->rdn_valid_id = $request->ipt_rdn_valid_id;
        $link_work->rdn_bw = $request->ipt_rdn_bw;
        $link_work->rdn_routed_ip = $request->ipt_rdn_routed_ip;
        $link_work->rdn_cp_ip = $request->ipt_rdn_cp_ip;

        $link_work->rdn_hosted_server_ip = $request->ipt_rdn_hosted_server_ip;
        $link_work->rdn_number_of_channel = $request->ipt_rdn_number_of_channel;
        $link_work->rdn_number = $request->ipt_rdn_number;

        $link_work->rdn_radio_slave_ip = $request->ipt_rdn_radio_slave_ip;
        $link_work->rdn_radio_master_ip = $request->ipt_rdn_radio_master_ip;
        $link_work->rdn_host_group = $request->ipt_rdn_host_group;
        $link_work->rdn_monitoring_ip = $request->ipt_rdn_monitoring_ip;
        $link_work->rdn_link_work_assign = $request->ipt_rdn_link_work_assign;
        $link_work->rdn_link_imp_supervisor = $request->ipt_rdn_link_imp_supervisor;
        $link_work->rdn_link_work_ert = $request->ipt_rdn_link_work_ert;
        $link_work->rdn_link_tec_supervisor = $request->ipt_rdn_link_tec_supervisor;
        $link_work->rdn_link_remarks = $request->ipt_rdn_link_remarks;
        $link_work->rdn_ac_status = $request->ipt_rdn_ac_status;
        $link_work->rdn_signature_tec = $request->ipt_rdn_signature_tec;
        $link_work->rdn_signature_imp = $request->ipt_rdn_signature_imp;
        $link_work->rdn_link_work_assign_2 = $request->ipt_rdn_link_work_assign_2;
        $link_work->rdn_commissioning_date = $request->ipt_rdn_commissioning_date;
        $link_work->rdn_signature_design = $request->ipt_rdn_signature_design;
        $link_work->rdn_signature_unit_head = $request->ipt_rdn_signature_unit_head;
        $link_work->rdn_link_monitoring = $request->ipt_rdn_link_monitoring;
        $link_work->rdn_sch_sat_from = $request->rdn_sch_sat_from;
        $link_work->rdn_sch_sun_from = $request->rdn_sch_sun_from;
        $link_work->rdn_sch_mon_from = $request->rdn_sch_mon_from;
        $link_work->rdn_sch_tue_from = $request->rdn_sch_tue_from;
        $link_work->rdn_sch_wed_from = $request->rdn_sch_wed_from;
        $link_work->rdn_sch_thu_from = $request->rdn_sch_thu_from;
        $link_work->rdn_sch_fri_from = $request->rdn_sch_fri_from;
        $link_work->rdn_sch_sat_to = $request->rdn_sch_sat_to;
        $link_work->rdn_sch_sun_to = $request->rdn_sch_sun_to;
        $link_work->rdn_sch_mon_to = $request->rdn_sch_mon_to;
        $link_work->rdn_sch_tue_to = $request->rdn_sch_tue_to;
        $link_work->rdn_sch_wed_to = $request->rdn_sch_wed_to;
        $link_work->rdn_sch_thu_to = $request->rdn_sch_thu_to;
        $link_work->rdn_sch_fri_to = $request->rdn_sch_fri_to;

        $link_work->pri_link_type = $request->pri_ipt_link_type;
        $link_work->rdn_link_type = $request->rdn_ipt_link_type;

        $link_work->pri_source_location = $request->ipt_pri_source_location;
        $link_work->pri_destination_location = $request->ipt_pri_destination_location;
        $link_work->pri_link_provider = $request->ipt_pri_link_provider;
        $link_work->rdn_source_location = $request->ipt_rdn_source_location;
        $link_work->rdn_destination_location = $request->ipt_rdn_destination_location;
        $link_work->rdn_link_provider = $request->ipt_rdn_link_provider;

        $link_work->pri_bw_type = $request->ipt_pri_bw_type;
        $link_work->rdn_bw_type = $request->ipt_rdn_bw_type;
        
        $link_work->save();

        if($request->ipt_stage_link != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->ipt_stage_link]);
        }

        $data = "<h4>Link Information Inserted Successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }
    // end code for ipt client

    public function edit_customers($client_id, $service_data_id) {
        $data = [];
        $data['client_id'] = $client_id;
        $data['service_data_id'] = $service_data_id;
        $query = DB::select("SELECT st.service_type_name, st.id AS service_id FROM servicetypes AS st INNER JOIN service_data AS sd ON st.id=sd.service_id WHERE sd.id='{$service_data_id}'")[0];
        $data['service_name'] = $query->service_type_name;
        $data['service_id'] = $query->service_id;
        
        // only for content data
        if($data['service_name'] == "Content") {
            $data['table_one_data'] = Contenttableone::where('service_data_id', $service_data_id)->get();
            $data['table_two_data'] = Contenttabletwo::where('service_data_id', $service_data_id)->get();
        }

        // basic data
        $data['area_codes'] = Areacode::all();
        $data['service_types'] = Servicetype::all();
        $data['link_types'] = Linktype::all();
        $data['sub_clients'] = Subclient::all();
        $data['assign'] = Employee::all();
        $data['devices'] = Devicename::all();
        $data['models'] = Devicemodel::all();
        $data['hosts'] = Hostgroup::all();
        $data['switchs'] = Switchname::all();
        $data['marketings'] = Marketingperson::where('department', 'Sales & Marketing')->orderby('name')->get();
        $data['msservices'] = Msservice::all();
        // $data['pops'] = DB::select("SELECT DISTINCT pop_name FROM switchnames ORDER BY pop_name");
        $data['pops'] = DB::select("SELECT * FROM switchnames GROUP BY pop_name ORDER BY pop_name");
        $data['pop_devices'] = DB::select("SELECT sw_name FROM switchnames ORDER BY sw_name");

        $data['get_primary'] = Customerdata::where('id', '=', $client_id)->first();
        // dd($data['get_primary']);
        $data['service_type'] = $data['get_primary']->service_name;
        $data['get_design'] = DesignWork::where('service_data_id', '=', $service_data_id)->first();
        $data['get_cable'] = CableWork::where('service_data_id', '=', $service_data_id)->first();
        $data['get_fusion'] = FusionWork::where('service_data_id', '=', $service_data_id)->first();
        $data['get_link'] = LinkInformation::where('service_data_id', '=', $service_data_id)->first();

        return view('customer.edit.edit_customers', $data);
    }


    // edit code for data client
    public function edit_primary_phase(Request $request) {
        $id = $request->customer_id;

        $cus_data = Customerdata::find($id);
        // $cus_data->service_name = 'data';
        $cus_data->date = $request->data_date;
        $cus_data->advice_no = $request->data_advice_no;
        $cus_data->client_name = $request->data_client_name;
        $cus_data->area_code = $request->data_area_code;
        $cus_data->service_type = $request->data_service_type;
        
        $cus_data->ert = $request->data_ert;
        $cus_data->branch = $request->data_branch;
        $cus_data->address = $request->data_address;
        $cus_data->imp_supervisor = $request->data_imp_supervisor;
        $cus_data->design_supervisor = $request->data_design_supervisor;
        $cus_data->assign = $request->data_assign;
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
        $cus_data->current_stage = $request->data_stage_primary;
        $cus_data->marketing_person = $request->data_marketing_person;
        $cus_data->primary_contact = $request->data_primary_contact;

        $cus_data->district = $request->district;
        $cus_data->created_by = Auth::user()->name;
        $cus_data->save();

        if($request->form_type == 'add_new') {
            // insert data to the customer data
            $service_data = new ServiceData;
            $service_data->customer_id = $request->customer_id;
            $service_data->service_id = $request->service_id;
            $service_data->created_by = Auth::user()->name;
            $service_data->created_at = date("Y-m-d");
            $service_data->status = 1;
            $service_data->save();

            // $data = "<h4>Client added to the primary phase successfully</h4>";
            return Response::json(array('success'=>true, 'service_data_id'=>$service_data->id), 200);
            echo $data;
            exit;
        }

        // $data = "<h4>Client added to the primary phase successfully</h4>";
        return Response::json(array('success' => true), 200);
        // echo $data;
        exit;

    }

    public function edit_design_phase(Request $request) {

        // find customer if exists
        $customer_id = $request->customer_id;
        $service_data_id = $request->service_data_id;
        $find_cust = DesignWork::where('service_data_id', '=', $service_data_id)->first();

        // $find_cust = DesignWork::where('customer_id', '=', $customer_id)->first();

        if($find_cust) {
            $id = $find_cust->id;
            $design_phase = DesignWork::find($id);
        }
        else {
            $design_phase = new DesignWork;
        }

        $design_phase->service_data_id = $service_data_id;
        $design_phase->customer_id = $customer_id;
        $design_phase->service_id = $request->service_id;
        $design_phase->pri_pop_name = $request->pop_name;
        $design_phase->pri_device_name = $request->device_name;
        $design_phase->pri_sw_port = $request->data_pri_sw_port;
        $design_phase->pri_tx_rx_type = $request->data_pri_tx_rx_type;
        $design_phase->pri_fibar_plan = $request->data_pri_fibar_plan;
        $design_phase->pri_existing_fiber = $request->data_pri_existing_fiber;
        $design_phase->pri_existing_fibar_details = $request->data_pri_existing_fibar_details;
        $design_phase->pri_implement_as_design = $request->data_pri_implement_as_design;
        $design_phase->pri_design_etr = $request->data_pri_design_etr;
        $design_phase->pri_design_assign = $request->data_pri_design_assign;
        $design_phase->pri_design_remarks = $request->data_pri_design_remarks;
        $design_phase->pri_attachment = $request->attachment;

        $design_phase->rdn_pop_name = $request->rdn_pop_name;
        $design_phase->rdn_device_name = $request->rdn_device_name;
        $design_phase->rdn_sw_port = $request->data_rdn_sw_port;
        $design_phase->rdn_tx_rx_type = $request->data_rdn_tx_rx_type;
        $design_phase->rdn_fibar_plan = $request->data_rdn_fibar_plan;
        $design_phase->rdn_existing_fiber = $request->data_rdn_existing_fiber;
        $design_phase->rdn_existing_fibar_details = $request->data_rdn_existing_fibar_details;
        $design_phase->rdn_implement_as_design = $request->data_rdn_implement_as_design;
        $design_phase->rdn_design_etr = $request->data_rdn_design_etr;
        $design_phase->rdn_design_assign = $request->data_rdn_design_assign;
        $design_phase->rdn_design_remarks = $request->data_rdn_design_remarks;
        $design_phase->rdn_attachment = $request->rdn_attachment;
        
        $design_phase->pri_device_ip = $request->data_pri_sw_ip;
        $design_phase->rdn_device_ip = $request->data_rdn_sw_ip;

        $design_phase->save();

        if($request->edit_stage_design != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->edit_stage_design]);
        }

        $data = "<h4>Design Phase Updated Successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }

    public function edit_cable_phase(Request $request) {

        // find customer if exists
        $customer_id = $request->customer_id;
        $service_data_id = $request->service_data_id;
        $find_cust = CableWork::where('service_data_id', '=', $service_data_id)->first();
        if($find_cust) {
            $id = $find_cust->id;
            $cable_phase = CableWork::find($id);
        }
        else {
            $cable_phase = new CableWork;
        }

        $cable_phase->service_data_id = $request->service_data_id;
        $cable_phase->customer_id = $request->customer_id;
        $cable_phase->service_id = $request->service_id;
        $cable_phase->pri_fiber_core = $request->data_pri_fiber_core;
        $cable_phase->pri_core_length = $request->data_pri_core_length;
        $cable_phase->pri_cable_reading = $request->data_pri_cable_reading;
        $cable_phase->pri_cable_work_ert = $request->data_pri_cable_work_ert;
        $cable_phase->pri_cable_work_done_by = $request->data_pri_cable_work_done_by;
        $cable_phase->pri_supervised_by = $request->data_pri_supervised_by;
        $cable_phase->pri_cable_work_assign = $request->data_pri_cable_work_assign;

        $cable_phase->rdn_fiber_core = $request->data_rdn_fiber_core;
        $cable_phase->rdn_core_length = $request->data_rdn_core_length;
        $cable_phase->rdn_cable_reading = $request->data_rdn_cable_reading;
        $cable_phase->rdn_cable_work_ert = $request->data_rdn_cable_work_ert;
        $cable_phase->rdn_cable_work_done_by = $request->data_rdn_cable_work_done_by;
        $cable_phase->rdn_supervised_by = $request->data_rdn_supervised_by;
        $cable_phase->rdn_cable_work_assign = $request->data_rdn_cable_work_assign;
        
        $cable_phase->save();

        if($request->edit_stage_cable != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->edit_stage_cable]);
        }

        $data = "<h4>Cable Work Data Updated Successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }

    public function edit_fusion_phase(Request $request) {

        // find customer if exists
        $customer_id = $request->customer_id;
        $service_data_id = $request->service_data_id;
        $find_cust = FusionWork::where('service_data_id', '=', $service_data_id)->first();
        if($find_cust) {
            $id = $find_cust->id;
            $fusion_work = FusionWork::find($id);
        }
        else {
            $fusion_work = new FusionWork;
        }

        $fusion_work->service_data_id = $request->service_data_id;
        $fusion_work->customer_id = $request->customer_id;
        $fusion_work->service_id = $request->service_id;
        $fusion_work->pri_fpc_tag = $request->data_pri_fpc_tag;
        $fusion_work->pri_utp_tag = $request->data_pri_utp_tag;
        $fusion_work->pri_ifc_nos = $request->data_pri_ifc_nos;
        $fusion_work->pri_dist_boom_cable = $request->data_pri_dist_boom_cable;
        $fusion_work->pri_dbx_fusion_by = $request->data_pri_dbx_fusion_by;
        $fusion_work->pri_cp_fusion_by = $request->data_pri_cp_fusion_by;
        $fusion_work->pri_other_fusion_by = $request->data_pri_other_fusion_by;
        $fusion_work->pri_fusion_work_ert = $request->data_pri_fusion_work_ert;
        $fusion_work->pri_fusion_imp_supervisior = $request->data_pri_fusion_imp_supervisior;
        $fusion_work->pri_fusion_tec_supervisor = $request->data_pri_fusion_tec_supervisor;
        $fusion_work->pri_fusion_work_assign = $request->data_pri_fusion_work_assign;
        $fusion_work->pri_dist_boom_cable_details = $request->data_pri_dist_boom_cable_details;
        $fusion_work->pri_device_name_1 = $request->data_device_name_1;
        $fusion_work->pri_device_name_2 = $request->data_device_name_2;
        $fusion_work->pri_device_name_3 = $request->data_device_name_3;
        $fusion_work->pri_device_name_4 = $request->data_device_name_4;
        $fusion_work->pri_device_model_1 = $request->data_device_model_1;
        $fusion_work->pri_device_model_2 = $request->data_device_model_2;
        $fusion_work->pri_device_model_3 = $request->data_device_model_3;
        $fusion_work->pri_device_model_4 = $request->data_device_model_4;

        $fusion_work->rdn_fpc_tag = $request->data_rdn_fpc_tag;
        $fusion_work->rdn_utp_tag = $request->data_rdn_utp_tag;
        $fusion_work->rdn_ifc_nos = $request->data_rdn_ifc_nos;
        $fusion_work->rdn_dist_boom_cable = $request->data_rdn_dist_boom_cable;
        $fusion_work->rdn_dbx_fusion_by = $request->data_rdn_dbx_fusion_by;
        $fusion_work->rdn_cp_fusion_by = $request->data_rdn_cp_fusion_by;
        $fusion_work->rdn_other_fusion_by = $request->data_rdn_other_fusion_by;
        $fusion_work->rdn_fusion_work_ert = $request->data_rdn_fusion_work_ert;
        $fusion_work->rdn_fusion_imp_supervisior = $request->data_rdn_fusion_imp_supervisior;
        $fusion_work->rdn_fusion_tec_supervisor = $request->data_rdn_fusion_tec_supervisor;
        $fusion_work->rdn_fusion_work_assign = $request->data_rdn_fusion_work_assign;
        $fusion_work->rdn_dist_boom_cable_details = $request->data_rdn_dist_boom_cable_details;
        $fusion_work->rdn_device_name_1 = $request->data_device_name_5;
        $fusion_work->rdn_device_name_2 = $request->data_device_name_6;
        $fusion_work->rdn_device_name_3 = $request->data_device_name_7;
        $fusion_work->rdn_device_name_4 = $request->data_device_name_8;
        $fusion_work->rdn_device_model_1 = $request->data_device_model_5;
        $fusion_work->rdn_device_model_2 = $request->data_device_model_6;
        $fusion_work->rdn_device_model_3 = $request->data_device_model_7;
        $fusion_work->rdn_device_model_4 = $request->data_device_model_8;
        
        $fusion_work->save();

        if($request->edit_stage_fusion != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->edit_stage_fusion]);
        }

        $data = "<h4>Fusion Work Data Updated Successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }

    public function edit_link_phase(Request $request) {

        // find customer if exists
        $customer_id = $request->customer_id;
        $service_data_id = $request->service_data_id;
        $find_cust = LinkInformation::where('service_data_id', '=', $service_data_id)->first();
        if($find_cust) {
            $id = $find_cust->id;
            $link_work = LinkInformation::find($id);
        }
        else {
            $link_work = new LinkInformation;
        }

        $link_work->service_data_id = $request->service_data_id;
        $link_work->customer_id = $request->customer_id;
        $link_work->service_id = $request->service_id;
        $link_work->pri_cfg_attachment = $request->data_cfg_attachment;
        $link_work->pri_ip = $request->data_pri_ip;
        $link_work->pri_sm = $request->data_pri_sm;
        $link_work->pri_gw = $request->data_pri_gw;
        $link_work->pri_valid_id = $request->data_pri_valid_id;
        $link_work->pri_bw = $request->data_pri_bw;
        $link_work->pri_routed_ip = $request->data_pri_routed_ip;
        $link_work->pri_cp_ip = $request->data_pri_cp_ip;
        $link_work->pri_radio_slave_ip = $request->data_pri_radio_slave_ip;
        $link_work->pri_radio_master_ip = $request->data_pri_radio_master_ip;
        $link_work->pri_host_group = $request->data_pri_host_group;
        $link_work->pri_monitoring_ip = $request->data_pri_monitoring_ip;
        $link_work->pri_link_work_assign = $request->data_pri_link_work_assign;
        $link_work->pri_link_imp_supervisor = $request->data_pri_link_imp_supervisor;
        $link_work->pri_link_work_ert = $request->data_pri_link_work_ert;
        $link_work->pri_link_tec_supervisor = $request->data_pri_link_tec_supervisor;
        $link_work->pri_link_remarks = $request->data_pri_link_remarks;
        $link_work->pri_ac_status = $request->data_pri_ac_status;
        $link_work->pri_signature_tec = $request->data_pri_signature_tec;
        $link_work->pri_signature_imp = $request->data_pri_signature_imp;
        $link_work->pri_link_work_assign_2 = $request->data_pri_link_work_assign_2;
        $link_work->pri_commissioning_date = $request->data_pri_commissioning_date;
        $link_work->pri_signature_design = $request->data_pri_signature_design;
        $link_work->pri_signature_unit_head = $request->data_pri_signature_unit_head;
        $link_work->pri_link_monitoring = $request->data_pri_link_monitoring;
        $link_work->pri_sch_sat_from = $request->pri_sch_sat_from;
        $link_work->pri_sch_sun_from = $request->pri_sch_sun_from;
        $link_work->pri_sch_mon_from = $request->pri_sch_mon_from;
        $link_work->pri_sch_tue_from = $request->pri_sch_tue_from;
        $link_work->pri_sch_wed_from = $request->pri_sch_wed_from;
        $link_work->pri_sch_thu_from = $request->pri_sch_thu_from;
        $link_work->pri_sch_fri_from = $request->pri_sch_fri_from;
        $link_work->pri_sch_sat_to = $request->pri_sch_sat_to;
        $link_work->pri_sch_sun_to = $request->pri_sch_sun_to;
        $link_work->pri_sch_mon_to = $request->pri_sch_mon_to;
        $link_work->pri_sch_tue_to = $request->pri_sch_tue_to;
        $link_work->pri_sch_wed_to = $request->pri_sch_wed_to;
        $link_work->pri_sch_thu_to = $request->pri_sch_thu_to;
        $link_work->pri_sch_fri_to = $request->pri_sch_fri_to;

        $link_work->rdn_cfg_attachment = $request->data_cfg_attachment_2;
        $link_work->rdn_ip = $request->data_rdn_ip;
        $link_work->rdn_sm = $request->data_rdn_sm;
        $link_work->rdn_gw = $request->data_rdn_gw;
        $link_work->rdn_valid_id = $request->data_rdn_valid_id;
        $link_work->rdn_bw = $request->data_rdn_bw;
        $link_work->rdn_routed_ip = $request->data_rdn_routed_ip;
        $link_work->rdn_cp_ip = $request->data_rdn_cp_ip;
        $link_work->rdn_radio_slave_ip = $request->data_rdn_radio_slave_ip;
        $link_work->rdn_radio_master_ip = $request->data_rdn_radio_master_ip;
        $link_work->rdn_host_group = $request->data_rdn_host_group;
        $link_work->rdn_monitoring_ip = $request->data_rdn_monitoring_ip;
        $link_work->rdn_link_work_assign = $request->data_rdn_link_work_assign;
        $link_work->rdn_link_imp_supervisor = $request->data_rdn_link_imp_supervisor;
        $link_work->rdn_link_work_ert = $request->data_rdn_link_work_ert;
        $link_work->rdn_link_tec_supervisor = $request->data_rdn_link_tec_supervisor;
        $link_work->rdn_link_remarks = $request->data_rdn_link_remarks;
        $link_work->rdn_ac_status = $request->data_rdn_ac_status;
        $link_work->rdn_signature_tec = $request->data_rdn_signature_tec;
        $link_work->rdn_signature_imp = $request->data_rdn_signature_imp;
        $link_work->rdn_link_work_assign_2 = $request->data_rdn_link_work_assign_2;
        $link_work->rdn_commissioning_date = $request->data_rdn_commissioning_date;
        $link_work->rdn_signature_design = $request->data_rdn_signature_design;
        $link_work->rdn_signature_unit_head = $request->data_rdn_signature_unit_head;
        $link_work->rdn_link_monitoring = $request->data_rdn_link_monitoring;
        $link_work->rdn_sch_sat_from = $request->rdn_sch_sat_from;
        $link_work->rdn_sch_sun_from = $request->rdn_sch_sun_from;
        $link_work->rdn_sch_mon_from = $request->rdn_sch_mon_from;
        $link_work->rdn_sch_tue_from = $request->rdn_sch_tue_from;
        $link_work->rdn_sch_wed_from = $request->rdn_sch_wed_from;
        $link_work->rdn_sch_thu_from = $request->rdn_sch_thu_from;
        $link_work->rdn_sch_fri_from = $request->rdn_sch_fri_from;
        $link_work->rdn_sch_sat_to = $request->rdn_sch_sat_to;
        $link_work->rdn_sch_sun_to = $request->rdn_sch_sun_to;
        $link_work->rdn_sch_mon_to = $request->rdn_sch_mon_to;
        $link_work->rdn_sch_tue_to = $request->rdn_sch_tue_to;
        $link_work->rdn_sch_wed_to = $request->rdn_sch_wed_to;
        $link_work->rdn_sch_thu_to = $request->rdn_sch_thu_to;
        $link_work->rdn_sch_fri_to = $request->rdn_sch_fri_to;

        $link_work->pri_link_type = $request->pri_data_link_type;
        $link_work->rdn_link_type = $request->rdn_data_link_type;

        $link_work->pri_bw_type = $request->data_pri_bw_type;
        $link_work->rdn_bw_type = $request->data_rdn_bw_type;
        
        $link_work->save();

        if($request->edit_stage_link != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->edit_stage_link]);
        }

        $data = "<h4>Link Information Updated Successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }
    // end edit code for data client

    // edit code for internet ------------------------------
    public function edit_int_design_phase(Request $request) {

        // find customer if exists
        $customer_id = $request->customer_id;
        $service_data_id = $request->service_data_id;
        $find_cust = DesignWork::where('service_data_id', '=', $service_data_id)->first();

        // $find_cust = DesignWork::where('customer_id', '=', $customer_id)->first();

        if($find_cust) {
            $id = $find_cust->id;
            $design_phase = DesignWork::find($id);
        }
        else {
            $design_phase = new DesignWork;
        }

        $design_phase->service_data_id = $request->service_data_id;
        $design_phase->customer_id = $request->customer_id;
        $design_phase->service_id = $request->service_id;
        $design_phase->service_id = $request->service_id;
        $design_phase->pri_pop_name = $request->int_pop_name;
        $design_phase->pri_device_name = $request->int_device_name;
        $design_phase->pri_sw_port = $request->int_pri_sw_port;
        $design_phase->pri_tx_rx_type = $request->int_pri_tx_rx_type;
        $design_phase->pri_fibar_plan = $request->int_pri_fibar_plan;
        $design_phase->pri_existing_fiber = $request->int_pri_existing_fiber;
        $design_phase->pri_existing_fibar_details = $request->int_pri_existing_fibar_details;
        $design_phase->pri_implement_as_design = $request->int_pri_implement_as_design;
        $design_phase->pri_design_etr = $request->int_pri_design_etr;
        $design_phase->pri_design_assign = $request->int_pri_design_assign;
        $design_phase->pri_design_remarks = $request->int_pri_design_remarks;
        $design_phase->pri_attachment = $request->int_attachment;

        $design_phase->rdn_pop_name = $request->int_rdn_pop_name;
        $design_phase->rdn_device_name = $request->int_rdn_device_name;
        $design_phase->rdn_sw_port = $request->int_rdn_sw_port;
        $design_phase->rdn_tx_rx_type = $request->int_rdn_tx_rx_type;
        $design_phase->rdn_fibar_plan = $request->int_rdn_fibar_plan;
        $design_phase->rdn_existing_fiber = $request->int_rdn_existing_fiber;
        $design_phase->rdn_existing_fibar_details = $request->int_rdn_existing_fibar_details;
        $design_phase->rdn_implement_as_design = $request->int_rdn_implement_as_design;
        $design_phase->rdn_design_etr = $request->int_rdn_design_etr;
        $design_phase->rdn_design_assign = $request->int_rdn_design_assign;
        $design_phase->rdn_design_remarks = $request->int_rdn_design_remarks;
        $design_phase->rdn_attachment = $request->int_rdn_attachment;

        $design_phase->pri_device_ip = $request->int_pri_sw_ip;
        $design_phase->rdn_device_ip = $request->int_rdn_sw_ip;

        $design_phase->save();

        if($request->int_stage_design != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->int_stage_design]);
        }

        $data = "<h4>Design Phase Updated Successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }

    public function edit_int_cable_phase(Request $request) {

        // find customer if exists
        $customer_id = $request->customer_id;
        $service_data_id = $request->service_data_id;
        $find_cust = CableWork::where('service_data_id', '=', $service_data_id)->first();
        if($find_cust) {
            $id = $find_cust->id;
            $cable_phase = CableWork::find($id);
        }
        else {
            $cable_phase = new CableWork;
        }

        $cable_phase->service_data_id = $request->service_data_id;
        $cable_phase->customer_id = $request->customer_id;
        $cable_phase->service_id = $request->service_id;
        $cable_phase->pri_fiber_core = $request->int_pri_fiber_core;
        $cable_phase->pri_core_length = $request->int_pri_core_length;
        $cable_phase->pri_cable_reading = $request->int_pri_cable_reading;
        $cable_phase->pri_cable_work_ert = $request->int_pri_cable_work_ert;
        $cable_phase->pri_cable_work_done_by = $request->int_pri_cable_work_done_by;
        $cable_phase->pri_supervised_by = $request->int_pri_supervised_by;
        $cable_phase->pri_cable_work_assign = $request->int_pri_cable_work_assign;

        $cable_phase->rdn_fiber_core = $request->int_rdn_fiber_core;
        $cable_phase->rdn_core_length = $request->int_rdn_core_length;
        $cable_phase->rdn_cable_reading = $request->int_rdn_cable_reading;
        $cable_phase->rdn_cable_work_ert = $request->int_rdn_cable_work_ert;
        $cable_phase->rdn_cable_work_done_by = $request->int_rdn_cable_work_done_by;
        $cable_phase->rdn_supervised_by = $request->int_rdn_supervised_by;
        $cable_phase->rdn_cable_work_assign = $request->int_rdn_cable_work_assign;
        
        $cable_phase->save();

        if($request->int_stage_cable != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->int_stage_cable]);
        }

        $data = "<h4>Cable Work Data Updated Successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }

    public function edit_int_fusion_phase(Request $request) {

        // find customer if exists
        $customer_id = $request->customer_id;
        $service_data_id = $request->service_data_id;
        $find_cust = FusionWork::where('service_data_id', '=', $service_data_id)->first();
        if($find_cust) {
            $id = $find_cust->id;
            $fusion_work = FusionWork::find($id);
        }
        else {
            $fusion_work = new FusionWork;
        }

        $fusion_work->service_data_id = $request->service_data_id;
        $fusion_work->customer_id = $request->customer_id;
        $fusion_work->service_id = $request->service_id;
        $fusion_work->pri_fpc_tag = $request->int_pri_fpc_tag;
        $fusion_work->pri_utp_tag = $request->int_pri_utp_tag;
        $fusion_work->pri_ifc_nos = $request->int_pri_ifc_nos;
        $fusion_work->pri_dist_boom_cable = $request->int_pri_dist_boom_cable;
        $fusion_work->pri_dbx_fusion_by = $request->int_pri_dbx_fusion_by;
        $fusion_work->pri_cp_fusion_by = $request->int_pri_cp_fusion_by;
        $fusion_work->pri_other_fusion_by = $request->int_pri_other_fusion_by;
        $fusion_work->pri_fusion_work_ert = $request->int_pri_fusion_work_ert;
        $fusion_work->pri_fusion_imp_supervisior = $request->int_pri_fusion_imp_supervisior;
        $fusion_work->pri_fusion_tec_supervisor = $request->int_pri_fusion_tec_supervisor;
        $fusion_work->pri_fusion_work_assign = $request->int_pri_fusion_work_assign;
        $fusion_work->pri_dist_boom_cable_details = $request->int_pri_dist_boom_cable_details;
        $fusion_work->pri_device_name_1 = $request->int_device_name_1;
        $fusion_work->pri_device_name_2 = $request->int_device_name_2;
        $fusion_work->pri_device_name_3 = $request->int_device_name_3;
        $fusion_work->pri_device_name_4 = $request->int_device_name_4;
        $fusion_work->pri_device_model_1 = $request->int_device_model_1;
        $fusion_work->pri_device_model_2 = $request->int_device_model_2;
        $fusion_work->pri_device_model_3 = $request->int_device_model_3;
        $fusion_work->pri_device_model_4 = $request->int_device_model_4;

        $fusion_work->rdn_fpc_tag = $request->int_rdn_fpc_tag;
        $fusion_work->rdn_utp_tag = $request->int_rdn_utp_tag;
        $fusion_work->rdn_ifc_nos = $request->int_rdn_ifc_nos;
        $fusion_work->rdn_dist_boom_cable = $request->int_rdn_dist_boom_cable;
        $fusion_work->rdn_dbx_fusion_by = $request->int_rdn_dbx_fusion_by;
        $fusion_work->rdn_cp_fusion_by = $request->int_rdn_cp_fusion_by;
        $fusion_work->rdn_other_fusion_by = $request->int_rdn_other_fusion_by;
        $fusion_work->rdn_fusion_work_ert = $request->int_rdn_fusion_work_ert;
        $fusion_work->rdn_fusion_imp_supervisior = $request->int_rdn_fusion_imp_supervisior;
        $fusion_work->rdn_fusion_tec_supervisor = $request->int_rdn_fusion_tec_supervisor;
        $fusion_work->rdn_fusion_work_assign = $request->int_rdn_fusion_work_assign;
        $fusion_work->rdn_dist_boom_cable_details = $request->int_rdn_dist_boom_cable_details;
        $fusion_work->rdn_device_name_1 = $request->int_device_name_5;
        $fusion_work->rdn_device_name_2 = $request->int_device_name_6;
        $fusion_work->rdn_device_name_3 = $request->int_device_name_7;
        $fusion_work->rdn_device_name_4 = $request->int_device_name_8;
        $fusion_work->rdn_device_model_1 = $request->int_device_model_5;
        $fusion_work->rdn_device_model_2 = $request->int_device_model_6;
        $fusion_work->rdn_device_model_3 = $request->int_device_model_7;
        $fusion_work->rdn_device_model_4 = $request->int_device_model_8;
        
        $fusion_work->save();

        if($request->int_stage_fusion != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->int_stage_fusion]);
        }

        $data = "<h4>Fusion Work Data Updated Successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }

    public function edit_int_link_phase(Request $request) {

        // find customer if exists
        $customer_id = $request->customer_id;
        $service_data_id = $request->service_data_id;
        $find_cust = LinkInformation::where('service_data_id', '=', $service_data_id)->first();
        if($find_cust) {
            $id = $find_cust->id;
            $link_work = LinkInformation::find($id);
        }
        else {
            $link_work = new LinkInformation;
        }

        $link_work->service_data_id = $request->service_data_id;
        $link_work->customer_id = $request->customer_id;
        $link_work->service_id = $request->service_id;
        $link_work->pri_cfg_attachment = $request->int_cfg_attachment;
        $link_work->pri_ip = $request->int_pri_ip;
        $link_work->pri_sm = $request->int_pri_sm;
        $link_work->pri_gw = $request->int_pri_gw;
        $link_work->pri_valid_id = $request->int_pri_valid_id;
        $link_work->pri_bw = $request->int_pri_bw;
        $link_work->pri_routed_ip = $request->int_pri_routed_ip;
        $link_work->pri_cp_ip = $request->int_pri_cp_ip;
        $link_work->pri_radio_slave_ip = $request->int_pri_radio_slave_ip;
        $link_work->pri_radio_master_ip = $request->int_pri_radio_master_ip;
        $link_work->pri_host_group = $request->int_pri_host_group;
        $link_work->pri_monitoring_ip = $request->int_pri_monitoring_ip;
        $link_work->pri_link_work_assign = $request->int_pri_link_work_assign;
        $link_work->pri_link_imp_supervisor = $request->int_pri_link_imp_supervisor;
        $link_work->pri_link_work_ert = $request->int_pri_link_work_ert;
        $link_work->pri_link_tec_supervisor = $request->int_pri_link_tec_supervisor;
        $link_work->pri_link_remarks = $request->int_pri_link_remarks;
        $link_work->pri_ac_status = $request->int_pri_ac_status;
        $link_work->pri_signature_tec = $request->int_pri_signature_tec;
        $link_work->pri_signature_imp = $request->int_pri_signature_imp;
        $link_work->pri_link_work_assign_2 = $request->int_pri_link_work_assign_2;
        $link_work->pri_commissioning_date = $request->int_pri_commissioning_date;
        $link_work->pri_signature_design = $request->int_pri_signature_design;
        $link_work->pri_signature_unit_head = $request->int_pri_signature_unit_head;
        $link_work->pri_link_monitoring = $request->int_pri_link_monitoring;
        $link_work->pri_sch_sat_from = $request->pri_sch_sat_from;
        $link_work->pri_sch_sun_from = $request->pri_sch_sun_from;
        $link_work->pri_sch_mon_from = $request->pri_sch_mon_from;
        $link_work->pri_sch_tue_from = $request->pri_sch_tue_from;
        $link_work->pri_sch_wed_from = $request->pri_sch_wed_from;
        $link_work->pri_sch_thu_from = $request->pri_sch_thu_from;
        $link_work->pri_sch_fri_from = $request->pri_sch_fri_from;
        $link_work->pri_sch_sat_to = $request->pri_sch_sat_to;
        $link_work->pri_sch_sun_to = $request->pri_sch_sun_to;
        $link_work->pri_sch_mon_to = $request->pri_sch_mon_to;
        $link_work->pri_sch_tue_to = $request->pri_sch_tue_to;
        $link_work->pri_sch_wed_to = $request->pri_sch_wed_to;
        $link_work->pri_sch_thu_to = $request->pri_sch_thu_to;
        $link_work->pri_sch_fri_to = $request->pri_sch_fri_to;

        $link_work->rdn_cfg_attachment = $request->int_cfg_attachment_2;
        $link_work->rdn_ip = $request->int_rdn_ip;
        $link_work->rdn_sm = $request->int_rdn_sm;
        $link_work->rdn_gw = $request->int_rdn_gw;
        $link_work->rdn_valid_id = $request->int_rdn_valid_id;
        $link_work->rdn_bw = $request->int_rdn_bw;
        $link_work->rdn_routed_ip = $request->int_rdn_routed_ip;
        $link_work->rdn_cp_ip = $request->int_rdn_cp_ip;
        $link_work->rdn_radio_slave_ip = $request->int_rdn_radio_slave_ip;
        $link_work->rdn_radio_master_ip = $request->int_rdn_radio_master_ip;
        $link_work->rdn_host_group = $request->int_rdn_host_group;
        $link_work->rdn_monitoring_ip = $request->int_rdn_monitoring_ip;
        $link_work->rdn_link_work_assign = $request->int_rdn_link_work_assign;
        $link_work->rdn_link_imp_supervisor = $request->int_rdn_link_imp_supervisor;
        $link_work->rdn_link_work_ert = $request->int_rdn_link_work_ert;
        $link_work->rdn_link_tec_supervisor = $request->int_rdn_link_tec_supervisor;
        $link_work->rdn_link_remarks = $request->int_rdn_link_remarks;
        $link_work->rdn_ac_status = $request->int_rdn_ac_status;
        $link_work->rdn_signature_tec = $request->int_rdn_signature_tec;
        $link_work->rdn_signature_imp = $request->int_rdn_signature_imp;
        $link_work->rdn_link_work_assign_2 = $request->int_rdn_link_work_assign_2;
        $link_work->rdn_commissioning_date = $request->int_rdn_commissioning_date;
        $link_work->rdn_signature_design = $request->int_rdn_signature_design;
        $link_work->rdn_signature_unit_head = $request->int_rdn_signature_unit_head;
        $link_work->rdn_link_monitoring = $request->int_rdn_link_monitoring;
        $link_work->rdn_sch_sat_from = $request->rdn_sch_sat_from;
        $link_work->rdn_sch_sun_from = $request->rdn_sch_sun_from;
        $link_work->rdn_sch_mon_from = $request->rdn_sch_mon_from;
        $link_work->rdn_sch_tue_from = $request->rdn_sch_tue_from;
        $link_work->rdn_sch_wed_from = $request->rdn_sch_wed_from;
        $link_work->rdn_sch_thu_from = $request->rdn_sch_thu_from;
        $link_work->rdn_sch_fri_from = $request->rdn_sch_fri_from;
        $link_work->rdn_sch_sat_to = $request->rdn_sch_sat_to;
        $link_work->rdn_sch_sun_to = $request->rdn_sch_sun_to;
        $link_work->rdn_sch_mon_to = $request->rdn_sch_mon_to;
        $link_work->rdn_sch_tue_to = $request->rdn_sch_tue_to;
        $link_work->rdn_sch_wed_to = $request->rdn_sch_wed_to;
        $link_work->rdn_sch_thu_to = $request->rdn_sch_thu_to;
        $link_work->rdn_sch_fri_to = $request->rdn_sch_fri_to;

        $link_work->pri_link_type = $request->pri_int_link_type;
        $link_work->rdn_link_type = $request->rdn_int_link_type;

        $link_work->pri_bw_type = $request->int_pri_bw_type;
        $link_work->rdn_bw_type = $request->int_rdn_bw_type;
        
        $link_work->save();

        if($request->int_stage_link != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->int_stage_link]);
        }

        $data = "<h4>Link Information Updated Successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }
    // end edit code for internet --------------------------


    // edit code for content -------------------------------
    public function edit_content_design_phase(Request $request) {

        // find customer if exists
        $customer_id = $request->customer_id;
        $service_data_id = $request->service_data_id;
        $find_cust = DesignWork::where('service_data_id', '=', $service_data_id)->first();

        // $find_cust = DesignWork::where('customer_id', '=', $customer_id)->first();

        if($find_cust) {
            $id = $find_cust->id;
            $design_phase = DesignWork::find($id);
        }
        else {
            $design_phase = new DesignWork;
        }

        $design_phase->service_data_id = $request->service_data_id;
        $design_phase->customer_id = $request->customer_id;
        $design_phase->service_id = $request->service_id;
        $design_phase->service_id = $request->service_id;
        $design_phase->pri_pop_name = $request->content_pop_name;
        $design_phase->pri_device_name = $request->content_device_name;
        $design_phase->pri_sw_port = $request->content_pri_sw_port;
        $design_phase->pri_design_etr = $request->content_pri_design_etr;
        $design_phase->pri_design_assign = $request->content_pri_design_assign;
        $design_phase->pri_design_remarks = $request->content_pri_design_remarks;
        $design_phase->pri_attachment = $request->content_attachment;

        $design_phase->rdn_pop_name = $request->content_rdn_pop_name;
        $design_phase->rdn_device_name = $request->content_rdn_device_name;
        $design_phase->rdn_sw_port = $request->content_rdn_sw_port;
        $design_phase->rdn_design_etr = $request->content_rdn_design_etr;
        $design_phase->rdn_design_assign = $request->content_rdn_design_assign;
        $design_phase->rdn_design_remarks = $request->content_rdn_design_remarks;
        $design_phase->rdn_attachment = $request->content_rdn_attachment;
        $design_phase->save();

        if($request->content_stage_design != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->content_stage_design]);
        }

        $data = "<h4>Design Phase Updated Successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }

    public function edit_content_link_phase(Request $request) {

        // find customer if exists
        $customer_id = $request->customer_id;
        $service_data_id = $request->service_data_id;
        $find_cust = LinkInformation::where('service_data_id', '=', $service_data_id)->first();
        if($find_cust) {
            $id = $find_cust->id;
            $link_work = LinkInformation::find($id);
        }
        else {
            $link_work = new LinkInformation;
        }

        $link_work->service_data_id = $request->service_data_id;
        $link_work->customer_id = $request->customer_id;
        $link_work->service_id = $request->service_id;
        $link_work->pri_cfg_attachment = $request->content_cfg_attachment;
        $link_work->pri_ip = $request->content_pri_ip;
        $link_work->pri_sm = $request->content_pri_sm;
        $link_work->pri_gw = $request->content_pri_gw;
        $link_work->pri_valid_id = $request->content_pri_valid_id;
        $link_work->pri_bw = $request->content_pri_bw;
        $link_work->pri_routed_ip = $request->content_pri_routed_ip;
        $link_work->pri_cp_ip = $request->content_pri_cp_ip;
        $link_work->pri_radio_slave_ip = $request->content_pri_radio_slave_ip;
        $link_work->pri_radio_master_ip = $request->content_pri_radio_master_ip;
        $link_work->pri_host_group = $request->content_pri_host_group;
        $link_work->pri_monitoring_ip = $request->content_pri_monitoring_ip;
        $link_work->pri_link_work_assign = $request->content_pri_link_work_assign;
        $link_work->pri_link_imp_supervisor = $request->content_pri_link_imp_supervisor;
        $link_work->pri_link_work_ert = $request->content_pri_link_work_ert;
        $link_work->pri_link_tec_supervisor = $request->content_pri_link_tec_supervisor;
        $link_work->pri_link_remarks = $request->content_pri_link_remarks;
        $link_work->pri_ac_status = $request->content_pri_ac_status;
        $link_work->pri_signature_tec = $request->content_pri_signature_tec;
        $link_work->pri_signature_imp = $request->content_pri_signature_imp;
        $link_work->pri_link_work_assign_2 = $request->content_pri_link_work_assign_2;
        $link_work->pri_commissioning_date = $request->content_pri_commissioning_date;
        $link_work->pri_signature_design = $request->content_pri_signature_design;
        $link_work->pri_signature_unit_head = $request->content_pri_signature_unit_head;
        $link_work->pri_link_monitoring = $request->content_pri_link_monitoring;
        $link_work->pri_sch_sat_from = $request->pri_sch_sat_from;
        $link_work->pri_sch_sun_from = $request->pri_sch_sun_from;
        $link_work->pri_sch_mon_from = $request->pri_sch_mon_from;
        $link_work->pri_sch_tue_from = $request->pri_sch_tue_from;
        $link_work->pri_sch_wed_from = $request->pri_sch_wed_from;
        $link_work->pri_sch_thu_from = $request->pri_sch_thu_from;
        $link_work->pri_sch_fri_from = $request->pri_sch_fri_from;
        $link_work->pri_sch_sat_to = $request->pri_sch_sat_to;
        $link_work->pri_sch_sun_to = $request->pri_sch_sun_to;
        $link_work->pri_sch_mon_to = $request->pri_sch_mon_to;
        $link_work->pri_sch_tue_to = $request->pri_sch_tue_to;
        $link_work->pri_sch_wed_to = $request->pri_sch_wed_to;
        $link_work->pri_sch_thu_to = $request->pri_sch_thu_to;
        $link_work->pri_sch_fri_to = $request->pri_sch_fri_to;

        $link_work->rdn_cfg_attachment = $request->content_cfg_attachment_2;
        $link_work->rdn_ip = $request->content_rdn_ip;
        $link_work->rdn_sm = $request->content_rdn_sm;
        $link_work->rdn_gw = $request->content_rdn_gw;
        $link_work->rdn_valid_id = $request->content_rdn_valid_id;
        $link_work->rdn_bw = $request->content_rdn_bw;
        $link_work->rdn_routed_ip = $request->content_rdn_routed_ip;
        $link_work->rdn_cp_ip = $request->content_rdn_cp_ip;
        $link_work->rdn_radio_slave_ip = $request->content_rdn_radio_slave_ip;
        $link_work->rdn_radio_master_ip = $request->content_rdn_radio_master_ip;
        $link_work->rdn_host_group = $request->content_rdn_host_group;
        $link_work->rdn_monitoring_ip = $request->content_rdn_monitoring_ip;
        $link_work->rdn_link_work_assign = $request->content_rdn_link_work_assign;
        $link_work->rdn_link_imp_supervisor = $request->content_rdn_link_imp_supervisor;
        $link_work->rdn_link_work_ert = $request->content_rdn_link_work_ert;
        $link_work->rdn_link_tec_supervisor = $request->content_rdn_link_tec_supervisor;
        $link_work->rdn_link_remarks = $request->content_rdn_link_remarks;
        $link_work->rdn_ac_status = $request->content_rdn_ac_status;
        $link_work->rdn_signature_tec = $request->content_rdn_signature_tec;
        $link_work->rdn_signature_imp = $request->content_rdn_signature_imp;
        $link_work->rdn_link_work_assign_2 = $request->content_rdn_link_work_assign_2;
        $link_work->rdn_commissioning_date = $request->content_rdn_commissioning_date;
        $link_work->rdn_signature_design = $request->content_rdn_signature_design;
        $link_work->rdn_signature_unit_head = $request->content_rdn_signature_unit_head;
        $link_work->rdn_link_monitoring = $request->content_rdn_link_monitoring;
        $link_work->rdn_sch_sat_from = $request->rdn_sch_sat_from;
        $link_work->rdn_sch_sun_from = $request->rdn_sch_sun_from;
        $link_work->rdn_sch_mon_from = $request->rdn_sch_mon_from;
        $link_work->rdn_sch_tue_from = $request->rdn_sch_tue_from;
        $link_work->rdn_sch_wed_from = $request->rdn_sch_wed_from;
        $link_work->rdn_sch_thu_from = $request->rdn_sch_thu_from;
        $link_work->rdn_sch_fri_from = $request->rdn_sch_fri_from;
        $link_work->rdn_sch_sat_to = $request->rdn_sch_sat_to;
        $link_work->rdn_sch_sun_to = $request->rdn_sch_sun_to;
        $link_work->rdn_sch_mon_to = $request->rdn_sch_mon_to;
        $link_work->rdn_sch_tue_to = $request->rdn_sch_tue_to;
        $link_work->rdn_sch_wed_to = $request->rdn_sch_wed_to;
        $link_work->rdn_sch_thu_to = $request->rdn_sch_thu_to;
        $link_work->rdn_sch_fri_to = $request->rdn_sch_fri_to;

        $link_work->pri_link_type = $request->pri_content_link_type;
        $link_work->rdn_link_type = $request->rdn_content_link_type;

        $link_work->pri_source_location = $request->content_pri_source_location;
        $link_work->pri_destination_location = $request->content_pri_destination_location;
        $link_work->pri_link_provider = $request->content_pri_link_provider;
        $link_work->rdn_source_location = $request->content_rdn_source_location;
        $link_work->rdn_destination_location = $request->content_rdn_destination_location;
        $link_work->rdn_link_provider = $request->content_rdn_link_provider;

        $link_work->pri_bw_type = $request->content_pri_bw_type;
        $link_work->rdn_bw_type = $request->content_rdn_bw_type;

        $link_work->save();

        // delete existing data
        if(count($request->ids)) {
            // for($m=0; $m<count($request->id); $m++) {
                DB::table('content_table_1')->whereIn('id', $request->ids)->delete();
            // }
        }
        if(count($request->connected_point) || count($request->source_ip) || count($request->destination_ip) || count($request->bandwith) || count($request->poc) || count($request->remarks)) {
            for($i=0; $i<count($request->connected_point); $i++) {
                $table_one = new Contenttableone;
                // $table_one = Contenttableone::firstOrNew(array('id' => $request->ids[$i]));
                $table_one->service_data_id = $request->service_data_id;
                $table_one->customer_id = $request->customer_id;
                $table_one->service_id = $request->service_id;
                $table_one->connected_point = $request->connected_point[$i];
                $table_one->source_ip = $request->source_ip[$i];
                $table_one->destination_ip = $request->destination_ip[$i];
                $table_one->bandwith = $request->bandwith[$i];
                $table_one->poc = $request->poc[$i];
                $table_one->remarks = $request->remarks[$i];
                $table_one->save();
            }
        }

         // delete existing data
        if(count($request->id_2)) {
            // for($m=0; $m<count($request->id); $m++) {
                DB::table('content_table_2')->whereIn('id', $request->id_2)->delete(); 
            // }
        }
        if(count($request->device) || count($request->owned_by) || count($request->managed_by) || count($request->tbl2_remarks)) {
            for($j=0; $j<count($request->device); $j++) {
                $table_two = new Contenttabletwo;
                // $table_one = Contenttabletwo::firstOrNew(array('id' => $request->id_2[$j]));
                $table_two->service_data_id = $request->service_data_id;
                $table_two->customer_id = $request->customer_id;
                $table_two->service_id = $request->service_id;
                $table_two->device = $request->device[$j];
                $table_two->owned_by = $request->owned_by[$j];
                $table_two->managed_by = $request->managed_by[$j];
                $table_two->remarks = $request->tbl2_remarks[$j];
                $table_two->save();
            }
        }

        if($request->content_stage_link != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->content_stage_link]);
        }

        $data = "<h4>Link Information Updated Successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }
    // end edit code for content ---------------------------


    // edit code for ipt ----------------------------
    public function edit_ipt_design_phase(Request $request) {

        // find customer if exists
        $customer_id = $request->customer_id;
        $service_data_id = $request->service_data_id;
        $find_cust = DesignWork::where('service_data_id', '=', $service_data_id)->first();

        // $find_cust = DesignWork::where('customer_id', '=', $customer_id)->first();

        if($find_cust) {
            $id = $find_cust->id;
            $design_phase = DesignWork::find($id);
        }
        else {
            $design_phase = new DesignWork;
        }

        $design_phase->service_data_id = $request->service_data_id;
        $design_phase->customer_id = $request->customer_id;
        $design_phase->service_id = $request->service_id;
        $design_phase->service_id = $request->service_id;
        $design_phase->pri_pop_name = $request->ipt_pop_name;
        $design_phase->pri_device_name = $request->ipt_device_name;
        $design_phase->pri_sw_port = $request->ipt_pri_sw_port;
        $design_phase->pri_tx_rx_type = $request->ipt_pri_tx_rx_type;
        $design_phase->pri_fibar_plan = $request->ipt_pri_fibar_plan;
        $design_phase->pri_existing_fiber = $request->ipt_pri_existing_fiber;
        $design_phase->pri_existing_fibar_details = $request->ipt_pri_existing_fibar_details;
        $design_phase->pri_implement_as_design = $request->ipt_pri_implement_as_design;
        $design_phase->pri_design_etr = $request->ipt_pri_design_etr;
        $design_phase->pri_design_assign = $request->ipt_pri_design_assign;
        $design_phase->pri_design_remarks = $request->ipt_pri_design_remarks;
        $design_phase->pri_attachment = $request->ipt_attachment;

        $design_phase->rdn_pop_name = $request->ipt_rdn_pop_name;
        $design_phase->rdn_device_name = $request->ipt_rdn_device_name;
        $design_phase->rdn_sw_port = $request->ipt_rdn_sw_port;
        $design_phase->rdn_tx_rx_type = $request->ipt_rdn_tx_rx_type;
        $design_phase->rdn_fibar_plan = $request->ipt_rdn_fibar_plan;
        $design_phase->rdn_existing_fiber = $request->ipt_rdn_existing_fiber;
        $design_phase->rdn_existing_fibar_details = $request->ipt_rdn_existing_fibar_details;
        $design_phase->rdn_implement_as_design = $request->ipt_rdn_implement_as_design;
        $design_phase->rdn_design_etr = $request->ipt_rdn_design_etr;
        $design_phase->rdn_design_assign = $request->ipt_rdn_design_assign;
        $design_phase->rdn_design_remarks = $request->ipt_rdn_design_remarks;
        $design_phase->rdn_attachment = $request->ipt_rdn_attachment;

        $design_phase->pri_device_ip = $request->ipt_pri_sw_ip;
        $design_phase->rdn_device_ip = $request->ipt_rdn_sw_ip;

        $design_phase->save();

        if($request->ipt_stage_design != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->ipt_stage_design]);
        }

        $data = "<h4>Design Phase Updated Successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }

    public function edit_ipt_cable_phase(Request $request) {

        // find customer if exists
        $customer_id = $request->customer_id;
        $service_data_id = $request->service_data_id;
        $find_cust = CableWork::where('service_data_id', '=', $service_data_id)->first();
        if($find_cust) {
            $id = $find_cust->id;
            $cable_phase = CableWork::find($id);
        }
        else {
            $cable_phase = new CableWork;
        }

        $cable_phase->service_data_id = $request->service_data_id;
        $cable_phase->customer_id = $request->customer_id;
        $cable_phase->service_id = $request->service_id;
        $cable_phase->pri_fiber_core = $request->ipt_pri_fiber_core;
        $cable_phase->pri_core_length = $request->ipt_pri_core_length;
        $cable_phase->pri_cable_reading = $request->ipt_pri_cable_reading;
        $cable_phase->pri_cable_work_ert = $request->ipt_pri_cable_work_ert;
        $cable_phase->pri_cable_work_done_by = $request->ipt_pri_cable_work_done_by;
        $cable_phase->pri_supervised_by = $request->ipt_pri_supervised_by;
        $cable_phase->pri_cable_work_assign = $request->ipt_pri_cable_work_assign;

        $cable_phase->rdn_fiber_core = $request->ipt_rdn_fiber_core;
        $cable_phase->rdn_core_length = $request->ipt_rdn_core_length;
        $cable_phase->rdn_cable_reading = $request->ipt_rdn_cable_reading;
        $cable_phase->rdn_cable_work_ert = $request->ipt_rdn_cable_work_ert;
        $cable_phase->rdn_cable_work_done_by = $request->ipt_rdn_cable_work_done_by;
        $cable_phase->rdn_supervised_by = $request->ipt_rdn_supervised_by;
        $cable_phase->rdn_cable_work_assign = $request->ipt_rdn_cable_work_assign;
        
        $cable_phase->save();

        if($request->ipt_stage_cable != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->ipt_stage_cable]);
        }

        $data = "<h4>Cable Work Data Updated Successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }

    public function edit_ipt_fusion_phase(Request $request) {

        // find customer if exists
        $customer_id = $request->customer_id;
        $service_data_id = $request->service_data_id;
        $find_cust = FusionWork::where('service_data_id', '=', $service_data_id)->first();
        if($find_cust) {
            $id = $find_cust->id;
            $fusion_work = FusionWork::find($id);
        }
        else {
            $fusion_work = new FusionWork;
        }

        $fusion_work->service_data_id = $request->service_data_id;
        $fusion_work->customer_id = $request->customer_id;
        $fusion_work->service_id = $request->service_id;
        $fusion_work->pri_fpc_tag = $request->ipt_pri_fpc_tag;
        $fusion_work->pri_utp_tag = $request->ipt_pri_utp_tag;
        $fusion_work->pri_ifc_nos = $request->ipt_pri_ifc_nos;
        $fusion_work->pri_dist_boom_cable = $request->ipt_pri_dist_boom_cable;
        $fusion_work->pri_dbx_fusion_by = $request->ipt_pri_dbx_fusion_by;
        $fusion_work->pri_cp_fusion_by = $request->ipt_pri_cp_fusion_by;
        $fusion_work->pri_other_fusion_by = $request->ipt_pri_other_fusion_by;
        $fusion_work->pri_fusion_work_ert = $request->ipt_pri_fusion_work_ert;
        $fusion_work->pri_fusion_imp_supervisior = $request->ipt_pri_fusion_imp_supervisior;
        $fusion_work->pri_fusion_tec_supervisor = $request->ipt_pri_fusion_tec_supervisor;
        $fusion_work->pri_fusion_work_assign = $request->ipt_pri_fusion_work_assign;
        $fusion_work->pri_dist_boom_cable_details = $request->ipt_pri_dist_boom_cable_details;
        $fusion_work->pri_device_name_1 = $request->ipt_device_name_1;
        $fusion_work->pri_device_name_2 = $request->ipt_device_name_2;
        $fusion_work->pri_device_name_3 = $request->ipt_device_name_3;
        $fusion_work->pri_device_name_4 = $request->ipt_device_name_4;
        $fusion_work->pri_device_model_1 = $request->ipt_device_model_1;
        $fusion_work->pri_device_model_2 = $request->ipt_device_model_2;
        $fusion_work->pri_device_model_3 = $request->ipt_device_model_3;
        $fusion_work->pri_device_model_4 = $request->ipt_device_model_4;

        $fusion_work->rdn_fpc_tag = $request->ipt_rdn_fpc_tag;
        $fusion_work->rdn_utp_tag = $request->ipt_rdn_utp_tag;
        $fusion_work->rdn_ifc_nos = $request->ipt_rdn_ifc_nos;
        $fusion_work->rdn_dist_boom_cable = $request->ipt_rdn_dist_boom_cable;
        $fusion_work->rdn_dbx_fusion_by = $request->ipt_rdn_dbx_fusion_by;
        $fusion_work->rdn_cp_fusion_by = $request->ipt_rdn_cp_fusion_by;
        $fusion_work->rdn_other_fusion_by = $request->ipt_rdn_other_fusion_by;
        $fusion_work->rdn_fusion_work_ert = $request->ipt_rdn_fusion_work_ert;
        $fusion_work->rdn_fusion_imp_supervisior = $request->ipt_rdn_fusion_imp_supervisior;
        $fusion_work->rdn_fusion_tec_supervisor = $request->ipt_rdn_fusion_tec_supervisor;
        $fusion_work->rdn_fusion_work_assign = $request->ipt_rdn_fusion_work_assign;
        $fusion_work->rdn_dist_boom_cable_details = $request->ipt_rdn_dist_boom_cable_details;
        $fusion_work->rdn_device_name_1 = $request->ipt_device_name_5;
        $fusion_work->rdn_device_name_2 = $request->ipt_device_name_6;
        $fusion_work->rdn_device_name_3 = $request->ipt_device_name_7;
        $fusion_work->rdn_device_name_4 = $request->ipt_device_name_8;
        $fusion_work->rdn_device_model_1 = $request->ipt_device_model_5;
        $fusion_work->rdn_device_model_2 = $request->ipt_device_model_6;
        $fusion_work->rdn_device_model_3 = $request->ipt_device_model_7;
        $fusion_work->rdn_device_model_4 = $request->ipt_device_model_8;
        
        $fusion_work->save();

        if($request->ipt_stage_fusion != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->ipt_stage_fusion]);
        }

        $data = "<h4>Fusion Work Data Updated Successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }

    public function edit_ipt_link_phase(Request $request) {

        // find customer if exists
        $customer_id = $request->customer_id;
        $service_data_id = $request->service_data_id;
        $find_cust = LinkInformation::where('service_data_id', '=', $service_data_id)->first();
        if($find_cust) {
            $id = $find_cust->id;
            $link_work = LinkInformation::find($id);
        }
        else {
            $link_work = new LinkInformation;
        }

        $link_work->service_data_id = $request->service_data_id;
        $link_work->customer_id = $request->customer_id;
        $link_work->service_id = $request->service_id;
        $link_work->pri_cfg_attachment = $request->ipt_cfg_attachment;
        $link_work->pri_ip = $request->ipt_pri_ip;
        $link_work->pri_sm = $request->ipt_pri_sm;
        $link_work->pri_gw = $request->ipt_pri_gw;
        $link_work->pri_valid_id = $request->ipt_pri_valid_id;
        $link_work->pri_bw = $request->ipt_pri_bw;
        $link_work->pri_routed_ip = $request->ipt_pri_routed_ip;
        $link_work->pri_cp_ip = $request->ipt_pri_cp_ip;

        $link_work->pri_hosted_server_ip = $request->ipt_pri_hosted_server_ip;
        $link_work->pri_number_of_channel = $request->ipt_pri_number_of_channel;
        $link_work->pri_number = $request->ipt_pri_number;

        $link_work->pri_radio_slave_ip = $request->ipt_pri_radio_slave_ip;
        $link_work->pri_radio_master_ip = $request->ipt_pri_radio_master_ip;
        $link_work->pri_host_group = $request->ipt_pri_host_group;
        $link_work->pri_monitoring_ip = $request->ipt_pri_monitoring_ip;
        $link_work->pri_link_work_assign = $request->ipt_pri_link_work_assign;
        $link_work->pri_link_imp_supervisor = $request->ipt_pri_link_imp_supervisor;
        $link_work->pri_link_work_ert = $request->ipt_pri_link_work_ert;
        $link_work->pri_link_tec_supervisor = $request->ipt_pri_link_tec_supervisor;
        $link_work->pri_link_remarks = $request->ipt_pri_link_remarks;
        $link_work->pri_ac_status = $request->ipt_pri_ac_status;
        $link_work->pri_signature_tec = $request->ipt_pri_signature_tec;
        $link_work->pri_signature_imp = $request->ipt_pri_signature_imp;
        $link_work->pri_link_work_assign_2 = $request->ipt_pri_link_work_assign_2;
        $link_work->pri_commissioning_date = $request->ipt_pri_commissioning_date;
        $link_work->pri_signature_design = $request->ipt_pri_signature_design;
        $link_work->pri_signature_unit_head = $request->ipt_pri_signature_unit_head;
        $link_work->pri_link_monitoring = $request->ipt_pri_link_monitoring;
        $link_work->pri_sch_sat_from = $request->pri_sch_sat_from;
        $link_work->pri_sch_sun_from = $request->pri_sch_sun_from;
        $link_work->pri_sch_mon_from = $request->pri_sch_mon_from;
        $link_work->pri_sch_tue_from = $request->pri_sch_tue_from;
        $link_work->pri_sch_wed_from = $request->pri_sch_wed_from;
        $link_work->pri_sch_thu_from = $request->pri_sch_thu_from;
        $link_work->pri_sch_fri_from = $request->pri_sch_fri_from;
        $link_work->pri_sch_sat_to = $request->pri_sch_sat_to;
        $link_work->pri_sch_sun_to = $request->pri_sch_sun_to;
        $link_work->pri_sch_mon_to = $request->pri_sch_mon_to;
        $link_work->pri_sch_tue_to = $request->pri_sch_tue_to;
        $link_work->pri_sch_wed_to = $request->pri_sch_wed_to;
        $link_work->pri_sch_thu_to = $request->pri_sch_thu_to;
        $link_work->pri_sch_fri_to = $request->pri_sch_fri_to;

        $link_work->rdn_cfg_attachment = $request->ipt_cfg_attachment_2;
        $link_work->rdn_ip = $request->ipt_rdn_ip;
        $link_work->rdn_sm = $request->ipt_rdn_sm;
        $link_work->rdn_gw = $request->ipt_rdn_gw;
        $link_work->rdn_valid_id = $request->ipt_rdn_valid_id;
        $link_work->rdn_bw = $request->ipt_rdn_bw;
        $link_work->rdn_routed_ip = $request->ipt_rdn_routed_ip;
        $link_work->rdn_cp_ip = $request->ipt_rdn_cp_ip;

        $link_work->rdn_hosted_server_ip = $request->ipt_rdn_hosted_server_ip;
        $link_work->rdn_number_of_channel = $request->ipt_rdn_number_of_channel;
        $link_work->rdn_number = $request->ipt_rdn_number;
        
        $link_work->rdn_radio_slave_ip = $request->ipt_rdn_radio_slave_ip;
        $link_work->rdn_radio_master_ip = $request->ipt_rdn_radio_master_ip;
        $link_work->rdn_host_group = $request->ipt_rdn_host_group;
        $link_work->rdn_monitoring_ip = $request->ipt_rdn_monitoring_ip;
        $link_work->rdn_link_work_assign = $request->ipt_rdn_link_work_assign;
        $link_work->rdn_link_imp_supervisor = $request->ipt_rdn_link_imp_supervisor;
        $link_work->rdn_link_work_ert = $request->ipt_rdn_link_work_ert;
        $link_work->rdn_link_tec_supervisor = $request->ipt_rdn_link_tec_supervisor;
        $link_work->rdn_link_remarks = $request->ipt_rdn_link_remarks;
        $link_work->rdn_ac_status = $request->ipt_rdn_ac_status;
        $link_work->rdn_signature_tec = $request->ipt_rdn_signature_tec;
        $link_work->rdn_signature_imp = $request->ipt_rdn_signature_imp;
        $link_work->rdn_link_work_assign_2 = $request->ipt_rdn_link_work_assign_2;
        $link_work->rdn_commissioning_date = $request->ipt_rdn_commissioning_date;
        $link_work->rdn_signature_design = $request->ipt_rdn_signature_design;
        $link_work->rdn_signature_unit_head = $request->ipt_rdn_signature_unit_head;
        $link_work->rdn_link_monitoring = $request->ipt_rdn_link_monitoring;
        $link_work->rdn_sch_sat_from = $request->rdn_sch_sat_from;
        $link_work->rdn_sch_sun_from = $request->rdn_sch_sun_from;
        $link_work->rdn_sch_mon_from = $request->rdn_sch_mon_from;
        $link_work->rdn_sch_tue_from = $request->rdn_sch_tue_from;
        $link_work->rdn_sch_wed_from = $request->rdn_sch_wed_from;
        $link_work->rdn_sch_thu_from = $request->rdn_sch_thu_from;
        $link_work->rdn_sch_fri_from = $request->rdn_sch_fri_from;
        $link_work->rdn_sch_sat_to = $request->rdn_sch_sat_to;
        $link_work->rdn_sch_sun_to = $request->rdn_sch_sun_to;
        $link_work->rdn_sch_mon_to = $request->rdn_sch_mon_to;
        $link_work->rdn_sch_tue_to = $request->rdn_sch_tue_to;
        $link_work->rdn_sch_wed_to = $request->rdn_sch_wed_to;
        $link_work->rdn_sch_thu_to = $request->rdn_sch_thu_to;
        $link_work->rdn_sch_fri_to = $request->rdn_sch_fri_to;

        $link_work->pri_link_type = $request->pri_ipt_link_type;
        $link_work->rdn_link_type = $request->rdn_ipt_link_type;

        $link_work->pri_bw_type = $request->ipt_pri_bw_type;
        $link_work->rdn_bw_type = $request->ipt_rdn_bw_type;
        
        $link_work->save();

        if($request->ipt_stage_link != '-1') {
            DB::table('customer_data')->where('id', $request->customer_id)->update(['current_stage' => $request->ipt_stage_link]);
        }

        $data = "<h4>Link Information Updated Successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $cus_data->id), 200);
        echo $data;
        exit;

    }
    // end edit code for ipt --------------------------


    // file upload for data
    public function data_file_upload(Request $request) {
        if($_FILES['file']['name'] != '') {
            $test = explode('.', $_FILES['file']['name']);
            $extension = end($test);
            $name = rand(10000, 99999) . '.' . $extension;
            $location = base_path() . '/public/file/data/'.$name;
            move_uploaded_file($_FILES['file']['tmp_name'], $location);
            $view_file = url('file/data').'/'.$name;
            $delete_path = public_path().'/file/data/'.$name;

            return Response::json(array('data_view_file' => '<a target="_blank" href="'.$view_file.'"><img style="margin-left:143px;margin-top:10px" src="'.$view_file.'" width="250" class="img-thumbnail" /></a><a href="#" class="remove_data_file_upload" data-filedata="'.$delete_path.'" style="margin-left:143px;margin-top:10px;color:red">Remove</a>', 'data_file_name' => $name), 200);
            
            // return Response::json(array('data_view_file' => '<img src="'.$view_file.'" height="150" class="img-thumbnail" />', 'data_file_name' => $name), 200);
            exit;
        }
    }

    // cfg file upload for data
    public function data_cfg_upload(Request $request) {
        if($_FILES['file']['name'] != '') {
            $test = explode('.', $_FILES['file']['name']);
            $extension = end($test);
            $name = rand(10000, 99999) . '.' . $extension;
            $location = base_path() . '/public/file/data_cfg/'.$name;
            move_uploaded_file($_FILES['file']['tmp_name'], $location);
            $view_file = url('file/data_cfg').'/'.$name;
            $delete_path = public_path().'/file/data_cfg/'.$name;

            return Response::json(array('data_view_file' => '<a style="margin-left:143px;margin-top:10px" target="_blank" href="'.$view_file.'">View File</a><a href="#" class="remove_data_cfg_upload" data-filedata="'.$delete_path.'" style="margin-left:143px;margin-top:10px;color:red">X</a>', 'data_file_name' => $name), 200);
            
            // return Response::json(array('data_view_file' => '<img src="'.$view_file.'" height="150" class="img-thumbnail" />', 'data_file_name' => $name), 200);
            exit;
        }
    }

    // file upload for internet
    public function int_file_upload(Request $request) {
        if($_FILES['file']['name'] != '') {
            $test = explode('.', $_FILES['file']['name']);
            $extension = end($test);
            $name = rand(10000, 99999) . '.' . $extension;
            $location = base_path() . '/public/file/internet/'.$name;
            move_uploaded_file($_FILES['file']['tmp_name'], $location);
            $view_file = url('file/internet').'/'.$name;
            $delete_path = public_path().'/file/internet/'.$name;
            // $delete_path = 'public/file/internet/'.$name;
            
            return Response::json(array('data_view_file' => '<a target="_blank" href="'.$view_file.'"><img style="margin-left:143px;margin-top:10px" src="'.$view_file.'" width="250" class="img-thumbnail" /></a><a href="#" class="remove_int_file_upload" data-filedata="'.$delete_path.'" style="margin-left:143px;margin-top:10px;color:red">Remove</a>', 'data_file_name' => $name), 200);


            // return Response::json(array('data_view_file' => '<a href="'.$view_file.'" target="_blank">View File</a>', 'data_file_name' => $name), 200);
            exit;
        }
    }

    // cfg file upload for internet
    public function int_cfg_upload(Request $request) {
        if($_FILES['file']['name'] != '') {
            $test = explode('.', $_FILES['file']['name']);
            $extension = end($test);
            $name = rand(10000, 99999) . '.' . $extension;
            $location = base_path() . '/public/file/internet_cfg/'.$name;
            move_uploaded_file($_FILES['file']['tmp_name'], $location);
            $view_file = url('file/internet_cfg').'/'.$name;
            $delete_path = public_path().'/file/internet_cfg/'.$name;
            // $delete_path = 'public/file/internet/'.$name;
            
            return Response::json(array('int_view_file' => '<a style="margin-left:143px;margin-top:10px" target="_blank" href="'.$view_file.'">View File</a><a href="#" class="remove_int_cfg_upload" data-filedata="'.$delete_path.'" style="margin-left:143px;margin-top:10px;color:red">X</a>', 'int_file_name' => $name), 200);


            // return Response::json(array('data_view_file' => '<a href="'.$view_file.'" target="_blank">View File</a>', 'data_file_name' => $name), 200);
            exit;
        }
    }

    // file upload for content
    public function content_file_upload(Request $request) {
        if($_FILES['file']['name'] != '') {
            $test = explode('.', $_FILES['file']['name']);
            $extension = end($test);
            $name = rand(10000, 99999) . '.' . $extension;
            $location = base_path() . '/public/file/content/'.$name;
            move_uploaded_file($_FILES['file']['tmp_name'], $location);
            $view_file = url('file/content').'/'.$name;
            $delete_path = public_path().'/file/content/'.$name;

            return Response::json(array('data_view_file' => '<a target="_blank" href="'.$view_file.'"><img style="margin-left:143px;margin-top:10px" src="'.$view_file.'" width="250" class="img-thumbnail" /></a><a href="#" class="remove_content_file_upload" data-filedata="'.$delete_path.'" style="margin-left:143px;margin-top:10px;color:red">Remove</a>', 'data_file_name' => $name), 200);
            
            // return Response::json(array('data_view_file' => '<img src="'.$view_file.'" height="150" class="img-thumbnail" />', 'data_file_name' => $name), 200);
            exit;
        }
    }

    // cfg file upload for content
    public function content_cfg_upload(Request $request) {
        if($_FILES['file']['name'] != '') {
            $test = explode('.', $_FILES['file']['name']);
            $extension = end($test);
            $name = rand(10000, 99999) . '.' . $extension;
            $location = base_path() . '/public/file/content_cfg/'.$name;
            move_uploaded_file($_FILES['file']['tmp_name'], $location);
            $view_file = url('file/content_cfg').'/'.$name;
            $delete_path = public_path().'/file/content_cfg/'.$name;

            return Response::json(array('data_view_file' => '<a style="margin-left:143px;margin-top:10px" target="_blank" href="'.$view_file.'">View File</a><a href="#" class="remove_content_cfg_upload" data-filedata="'.$delete_path.'" style="margin-left:143px;margin-top:10px;color:red">X</a>', 'data_file_name' => $name), 200);
            
            // return Response::json(array('data_view_file' => '<img src="'.$view_file.'" height="150" class="img-thumbnail" />', 'data_file_name' => $name), 200);
            exit;
        }
    }

    // file upload for upstream
    public function upstream_file_upload(Request $request) {
        if($_FILES['file']['name'] != '') {
            $test = explode('.', $_FILES['file']['name']);
            $extension = end($test);
            $name = rand(10000, 99999) . '.' . $extension;
            $location = base_path() . '/public/file/upstream/'.$name;
            move_uploaded_file($_FILES['file']['tmp_name'], $location);
            $view_file = url('file/upstream').'/'.$name;
            $delete_path = public_path().'/file/upstream/'.$name;

            return Response::json(array('data_view_file' => '<a target="_blank" href="'.$view_file.'"><img style="margin-left:143px;margin-top:10px" src="'.$view_file.'" width="250" class="img-thumbnail" /></a><a href="#" class="remove_upstream_file_upload" data-filedata="'.$delete_path.'" style="margin-left:143px;margin-top:10px;color:red">Remove</a>', 'data_file_name' => $name), 200);
            
            // return Response::json(array('data_view_file' => '<img src="'.$view_file.'" height="150" class="img-thumbnail" />', 'data_file_name' => $name), 200);
            exit;
        }
    }

    // cfg file upload for upstream
    public function upstream_cfg_upload(Request $request) {
        if($_FILES['file']['name'] != '') {
            $test = explode('.', $_FILES['file']['name']);
            $extension = end($test);
            $name = rand(10000, 99999) . '.' . $extension;
            $location = base_path() . '/public/file/upstream_cfg/'.$name;
            move_uploaded_file($_FILES['file']['tmp_name'], $location);
            $view_file = url('file/upstream_cfg').'/'.$name;
            $delete_path = public_path().'/file/upstream_cfg/'.$name;

            return Response::json(array('data_view_file' => '<a style="margin-left:143px;margin-top:10px" target="_blank" href="'.$view_file.'">View File</a><a href="#" class="remove_upstream_cfg_upload" data-filedata="'.$delete_path.'" style="margin-left:143px;margin-top:10px;color:red">X</a>', 'data_file_name' => $name), 200);
            
            // return Response::json(array('data_view_file' => '<img src="'.$view_file.'" height="150" class="img-thumbnail" />', 'data_file_name' => $name), 200);
            exit;
        }
    }

    // file upload for backbone-feed
    public function backbone_feed_file_upload(Request $request) {
        if($_FILES['file']['name'] != '') {
            $test = explode('.', $_FILES['file']['name']);
            $extension = end($test);
            $name = rand(10000, 99999) . '.' . $extension;
            $location = base_path() . '/public/file/backbone_feed/'.$name;
            move_uploaded_file($_FILES['file']['tmp_name'], $location);
            $view_file = url('file/backbone_feed').'/'.$name;
            $delete_path = public_path().'/file/backbone_feed/'.$name;

            return Response::json(array('data_view_file' => '<a target="_blank" href="'.$view_file.'"><img style="margin-left:143px;margin-top:10px" src="'.$view_file.'" width="250" class="img-thumbnail" /></a><a href="#" class="remove_backbone_feed_file_upload" data-filedata="'.$delete_path.'" style="margin-left:143px;margin-top:10px;color:red">Remove</a>', 'data_file_name' => $name), 200);
            
            // return Response::json(array('data_view_file' => '<img src="'.$view_file.'" height="150" class="img-thumbnail" />', 'data_file_name' => $name), 200);
            exit;
        }
    }

    // cfg file upload for backbone-feed
    public function backbone_feed_cfg_upload(Request $request) {
        if($_FILES['file']['name'] != '') {
            $test = explode('.', $_FILES['file']['name']);
            $extension = end($test);
            $name = rand(10000, 99999) . '.' . $extension;
            $location = base_path() . '/public/file/backbone_feed_cfg/'.$name;
            move_uploaded_file($_FILES['file']['tmp_name'], $location);
            $view_file = url('file/backbone_feed_cfg').'/'.$name;
            $delete_path = public_path().'/file/backbone_feed_cfg/'.$name;

            return Response::json(array('data_view_file' => '<a style="margin-left:143px;margin-top:10px" target="_blank" href="'.$view_file.'">View File</a><a href="#" class="remove_backbone_feed_cfg_upload" data-filedata="'.$delete_path.'" style="margin-left:143px;margin-top:10px;color:red">X</a>', 'data_file_name' => $name), 200);
            
            // return Response::json(array('data_view_file' => '<img src="'.$view_file.'" height="150" class="img-thumbnail" />', 'data_file_name' => $name), 200);
            exit;
        }
    }

    // file upload for backbone-uplink
    public function backbone_uplink_file_upload(Request $request) {
        if($_FILES['file']['name'] != '') {
            $test = explode('.', $_FILES['file']['name']);
            $extension = end($test);
            $name = rand(10000, 99999) . '.' . $extension;
            $location = base_path() . '/public/file/backbone_uplink/'.$name;
            move_uploaded_file($_FILES['file']['tmp_name'], $location);
            $view_file = url('file/backbone_uplink').'/'.$name;
            $delete_path = public_path().'/file/backbone_uplink/'.$name;

            return Response::json(array('data_view_file' => '<a target="_blank" href="'.$view_file.'"><img style="margin-left:143px;margin-top:10px" src="'.$view_file.'" width="250" class="img-thumbnail" /></a><a href="#" class="remove_backbone_uplink_file_upload" data-filedata="'.$delete_path.'" style="margin-left:143px;margin-top:10px;color:red">Remove</a>', 'data_file_name' => $name), 200);
            
            // return Response::json(array('data_view_file' => '<img src="'.$view_file.'" height="150" class="img-thumbnail" />', 'data_file_name' => $name), 200);
            exit;
        }
    }

    // cfg file upload for backbone-uplink
    public function backbone_uplink_cfg_upload(Request $request) {
        if($_FILES['file']['name'] != '') {
            $test = explode('.', $_FILES['file']['name']);
            $extension = end($test);
            $name = rand(10000, 99999) . '.' . $extension;
            $location = base_path() . '/public/file/backbone_uplink_cfg/'.$name;
            move_uploaded_file($_FILES['file']['tmp_name'], $location);
            $view_file = url('file/backbone_uplink_cfg').'/'.$name;
            $delete_path = public_path().'/file/backbone_uplink_cfg/'.$name;

            return Response::json(array('data_view_file' => '<a style="margin-left:143px;margin-top:10px" target="_blank" href="'.$view_file.'">View File</a><a href="#" class="remove_backbone_uplink_cfg_upload" data-filedata="'.$delete_path.'" style="margin-left:143px;margin-top:10px;color:red">X</a>', 'data_file_name' => $name), 200);
            
            // return Response::json(array('data_view_file' => '<img src="'.$view_file.'" height="150" class="img-thumbnail" />', 'data_file_name' => $name), 200);
            exit;
        }
    }

    // remove file upload
    public function remove_int_file_upload(Request $request) {
        $file_link = $request->file_link;
        if (!unlink("$file_link")) {
            echo ("Error deleting $file_link");
        }
        else {
            // echo ("File Deleted $file_link Successfully");
            echo ("File Deleted Successfully");
        }
    }

    // file upload for ipt
    public function ipt_file_upload(Request $request) {
        if($_FILES['file']['name'] != '') {
            $test = explode('.', $_FILES['file']['name']);
            $extension = end($test);
            $name = rand(10000, 99999) . '.' . $extension;
            $location = base_path() . '/public/file/ipt/'.$name;
            move_uploaded_file($_FILES['file']['tmp_name'], $location);
            $view_file = url('file/ipt').'/'.$name;
            $delete_path = public_path().'/file/ipt/'.$name;
            
            return Response::json(array('data_view_file' => '<a target="_blank" href="'.$view_file.'"><img style="margin-left:143px;margin-top:10px" src="'.$view_file.'" width="250" class="img-thumbnail" /></a><a href="#" class="remove_int_file_upload" data-filedata="'.$delete_path.'" style="margin-left:143px;margin-top:10px;color:red">Remove</a>', 'data_file_name' => $name), 200);
            exit;
        }
    }

    // cfg file upload for ipt
    public function ipt_cfg_upload(Request $request) {
        if($_FILES['file']['name'] != '') {
            $test = explode('.', $_FILES['file']['name']);
            $extension = end($test);
            $name = rand(10000, 99999) . '.' . $extension;
            $location = base_path() . '/public/file/ipt_cfg/'.$name;
            move_uploaded_file($_FILES['file']['tmp_name'], $location);
            $view_file = url('file/ipt_cfg').'/'.$name;
            $delete_path = public_path().'/file/ipt_cfg/'.$name;
            // $delete_path = 'public/file/internet/'.$name;
            
            return Response::json(array('int_view_file' => '<a style="margin-left:143px;margin-top:10px" target="_blank" href="'.$view_file.'">View File</a><a href="#" class="remove_int_cfg_upload" data-filedata="'.$delete_path.'" style="margin-left:143px;margin-top:10px;color:red">X</a>', 'int_file_name' => $name), 200);


            // return Response::json(array('data_view_file' => '<a href="'.$view_file.'" target="_blank">View File</a>', 'data_file_name' => $name), 200);
            exit;
        }
    }

    // start client report
    public function filter_client_data_count(Request $request) {

        $client_name = isset($request->client_name) ? $request->client_name : "-1";
        $area_code = isset($request->area_code) ? $request->area_code : "-1";
        $service_name = isset($request->service_name) ? $request->service_name : "-1";
        $branch = isset($request->branch) ? $request->branch : "-1";
        $from_date = isset($request->from_date) ? $request->from_date : "-1";
        $to_date = isset($request->to_date) ? $request->to_date : "-1";
        $where = "";

        if($client_name) {
            $where .= " AND customer_data.`client_name`='{$client_name}' ";
        }

        if($area_code) {
            $where .= " AND customer_data.`area_code`='{$area_code}' ";
        }

        if($service_name) {
            $where .= " AND customer_data.`service_name`='{$service_name}' ";
        }

        if($branch) {
            $where .= " AND customer_data.`branch`='{$branch}' ";
        }

        if( (!empty($from_date) && $from_date != '-1') && (!empty($to_date) && $to_date != '-1') ) {
            $where .= " AND customer_data.`created_at` BETWEEN '{$from_date}' AND '{$to_date}' ";
        }

        $query = "SELECT COUNT(*) AS TotalCount FROM customer_data ";
        $new_query = $query . " WHERE 1=1 ".$where." ORDER BY customer_data.id DESC LIMIT 2000";
        $result = DB::select($new_query);
        if(count($result)) {
            echo json_encode($result);
        }
        else {
            echo '[]';
        }
    }

    public function filter_client_data(Request $request) {
        $client_name = isset($request->client_name) ? $request->client_name : "-1";
        $area_code = isset($request->area_code) ? $request->area_code : "-1";
        $service_name = isset($request->service_name) ? $request->service_name : "-1";
        $branch = isset($request->branch) ? $request->branch : "-1";
        $from_date = isset($request->from_date) ? $request->from_date : "-1";
        $to_date = isset($request->to_date) ? $request->to_date : "-1";
        $totalRecord = $request['totalRecord'];
        $start = $_REQUEST['start'];
        $sLimit = "";
        if ( isset( $start ) && $_REQUEST['length'] != '-1' )
        {
            $sLimit = "LIMIT ".intval( $start ).", ".
                intval( $_REQUEST['length'] );
        }

        $where = "";

        if($client_name) {
            $where .= " AND customer_data.`client_name`='{$client_name}' ";
            //$where .= " AND customer_data.`client_name` LIKE '%{$client_name}%' ";
        }

        if($area_code) {
            $where .= " AND customer_data.`area_code`='{$area_code}' ";
        }

        if($service_name) {
            $where .= " AND customer_data.`service_name`='{$service_name}' ";
        }

        if($branch) {
            $where .= " AND customer_data.`branch`='{$branch}' ";
        }

        if( (!empty($from_date) && $from_date != '-1') && (!empty($to_date) && $to_date != '-1') ) {
            $where .= " AND customer_data.`created_at` BETWEEN '{$from_date}' AND '{$to_date}' ";
        }

        $query = "SELECT * FROM customer_data ";
        /*$query = " SELECT customer_data.id,customer_data.client_name,customer_data.area_code,customer_data.service_name,customer_data.branch,customer_data.current_stage,linkinformations.pri_commissioning_date AS comm_date 
                    FROM customer_data 
                    INNER JOIN linkinformations
                    ON customer_data.id = linkinformations.customer_id ";*/
        $new_query = $query . " WHERE 1=1 ".$where." order by customer_data.id desc ".$sLimit;

        $result = DB::select($new_query);

        $x = intval( $start ) + 1;
        $json = array();

        if (count($result) > 0) {
        foreach($result as $obj) {
            $arr =  array();
            $arr[] = $x;
            $arr[] = $obj->client_id;
            $arr[] = "<a href='view_client_details/{$obj->id}'>".$obj->client_name."</a>";
            $arr[] = $obj->area_code;
            $arr[] = $obj->branch;
            $arr[] = $obj->district;
            $arr[] = $obj->current_stage;
            // $arr[] = $obj->created_at;
            // $arr[] = $obj->comm_date;
            // $arr[] = "<a class='btn btn-primary btn-xs' href='view_ticket/{$obj->id}'>Edit</a>";
            $x = $x + 1;
            $json[] = $arr;
        }
        $json_data = array(
            "draw"            => intval( $_REQUEST['draw'] ),   // for every request/draw by clientside , they send a number as a parameter, when they recieve a response/data they first check the draw number, so we are sending same number in draw. 
            "recordsTotal"    => intval( $totalRecord ),  // total number of records
            "recordsFiltered" => intval( $totalRecord ), // total number of records after searching, if there is no searching then totalFiltered = totalData
            "data"            => $json   // total data array
            );
        echo  json_encode($json_data);
        } else {
        echo '[]';
        }

    }

    public function view_client_details($id) {
        $data = [];
        $client_id = $id;
        //$data['tct_summary'] = DB::select("SELECT * FROM tickets WHERE customer_id= '$client_id' LIMIT 5");
        $data['tct_summary'] = DB::select("SELECT id,customer_id,tct_no,ticket_for,created_at,category,restoration_time,ticket_status,service_type,
                            ROUND(AVG(ROUND(TIME_TO_SEC( TIMEDIFF(IF(restoration_time='0000-00-00 00:00:00',NOW(),restoration_time),created_at))/3600))) AS duration 
                            FROM tickets WHERE customer_id = '$client_id' GROUP BY id");
        $data['primary'] = Customerdata::where('id', '=', $client_id)->first();
        $data['custom_client_id'] = $data['primary']->client_id;
        $data['client_id'] = $id;
        $link_info = LinkInformation::where('customer_id', '=', $client_id)->first();
        $design_info = DesignWork::where('customer_id', '=', $client_id)->first();
        $tab_data = DB::select("SELECT sd.*, st.service_type_name, d.*, l.* FROM service_data AS sd LEFT JOIN designworks AS d ON sd.id=d.service_data_id LEFT JOIN linkinformations AS l ON sd.id=l.service_data_id LEFT JOIN servicetypes AS st ON sd.service_id=st.id WHERE sd.customer_id='{$client_id}'");
        if(count($tab_data)) {
            $data['tab_data'] = $tab_data;
        }
        else {
            $data['tab_data'] = array();
        }
        
        if(count($link_info)) {
            $data['pri_ip'] = $link_info->pri_ip;
            $data['pri_sm'] = $link_info->pri_sm;
            $data['pri_gw'] = $link_info->pri_gw;
            $data['pri_cp_ip'] = $link_info->cp_ip;
            $data['pri_routed_ip'] = $link_info->pri_routed_ip;
            $data['vlan_id_pri'] = $link_info->vlan_id_pri;
            $data['pri_bw'] = $link_info->pri_bw;
            $data['pri_link_remarks'] = $link_info->pri_link_remarks;
            $data['pri_ac_status'] = $link_info->pri_ac_status;
            $data['pri_commissioning_date'] = $link_info->pri_commissioning_date;

            $data['rdn_ip'] = $link_info->rdn_ip;
            $data['rdn_sm'] = $link_info->rdn_sm;
            $data['rdn_gw'] = $link_info->rdn_gw;
            $data['rdn_cp_ip'] = $link_info->cp_ip;
            $data['rdn_routed_ip'] = $link_info->rdn_routed_ip;
            $data['vlan_id_rdn'] = $link_info->vlan_id_pri;
            $data['rdn_bw'] = $link_info->rdn_bw;
            $data['rdn_link_remarks'] = $link_info->rdn_link_remarks;
            $data['rdn_ac_status'] = $link_info->rdn_ac_status;
            $data['rdn_commissioning_date'] = $link_info->rdn_commissioning_date;
            
        }
        else {
            $data['pri_ip'] = "";
            $data['pri_sm'] = "";
            $data['pri_gw'] = "";
            $data['pri_cp_ip'] = "";
            $data['pri_routed_ip'] = "";
            $data['vlan_id_pri'] = "";
            $data['pri_bw'] = "";
            $data['pri_link_remarks'] = "";
            $data['pri_ac_status'] = "";
            $data['pri_commissioning_date'] = "";

            $data['rdn_ip'] = "";
            $data['rdn_sm'] = "";
            $data['rdn_gw'] = "";
            $data['rdn_cp_ip'] = "";
            $data['rdn_routed_ip'] = "";
            $data['vlan_id_rdn'] = "";
            $data['rdn_bw'] = "";
            $data['rdn_link_remarks'] = "";
            $data['rdn_ac_status'] = "";
            $data['rdn_commissioning_date'] = "";
        }

        if(count($design_info)) {
            $data['pri_pop_name'] = $design_info->pri_pop_name;
            $data['pri_device_name'] = $design_info->pri_device_name;
            $data['pri_sw_port'] = $design_info->pri_sw_port;
            $data['pri_pop_device_ip'] = Switchname::where('pop_name', $data['pri_pop_name'])->first();
            $data['pri_pop_device_ip'] = count($data['pri_pop_device_ip']) ? $data['pri_pop_device_ip']->sw_ip : "";
            $data['pri_attachment'] = $design_info->pri_attachment;
            $data['rdn_attachment'] = $design_info->rdn_attachment;

            $data['rdn_pop_name'] = $design_info->rdn_pop_name;
            $data['rdn_device_name'] = $design_info->rdn_device_name;
            $data['rdn_sw_port'] = $design_info->rdn_sw_port;
            $data['rdn_pop_device_ip'] = Switchname::where('pop_name', $data['rdn_pop_name'])->first();
            $data['rdn_pop_device_ip'] = (count($data['rdn_pop_device_ip'])) ? $data['rdn_pop_device_ip']->sw_ip : "";
        }
        else {
            $data['pri_pop_name'] = "";
            $data['pri_device_name'] = "";
            $data['pri_sw_port'] = "";
            $data['pri_pop_device_ip'] = "";

            $data['rdn_pop_name'] = "";
            $data['rdn_device_name'] = "";
            $data['rdn_sw_port'] = "";
            $data['rdn_pop_device_ip'] = "";
        }
        return view('customer.view_client_details', $data);
    }
    // end client report

    // load client data
    public function loadclientdata() {
        $query = "SELECT id, service_name, client_name, address FROM customer_data";
        $data = DB::select($query);
        return response()->json($data); 
    }

    public function get_selected_client_data(Request $request) {
        $customer_id = $request->customer_id;
        $query = "SELECT * FROM customer_data WHERE id='{$customer_id}'";
        $data = DB::select($query);
        return response()->json($data);
    }

    public function pop_wise_device_name(Request $request) {
        $pop_name = $request->pop_name;

        $device_name = DB::select("SELECT * FROM switchnames WHERE pop_name='{$pop_name}' ORDER BY sw_name");
        $option_menu = "<option value=''>-- Select Device --</option>";
        if(count($device_name)) {
            // $option_menu ='<ul>';
            foreach($device_name as $list) {
                $option_menu.='<option value='.$list->sw_name.'>'.$list->sw_name.'</option>';
            }
            // $option_menu .= '</ul>';

            echo $option_menu;
            exit;

        }
        
        echo $option_menu;
        exit;
    }



    /*
    *******************************************************************
    *******************************************************************
                        customer ticketing
    *******************************************************************
    *******************************************************************
    */
    public function check_ticket(Request $request){
        $id = $request->id;
        //$counts = "";
        $check = DB::select("SELECT SUM(`total`) AS `total`,ticket_status, 
                GROUP_CONCAT(ticket_for SEPARATOR ' and ') AS Ticket_for
                FROM(
                SELECT COUNT(ticket_status) AS `total`, ticket_for,ticket_status 
                FROM tickets WHERE customer_id = '$id' AND ticket_status != 'Closed' AND ticket_for <> -1 
                GROUP BY ticket_for) AS M");
        /*foreach ($check as $value) {
           $counts = $value->total;
        }*/

        return json_encode($check);

    }
    public function create_ticket($id) {
        
        $data = [];
        $data['client_id'] = $id;
        $data['customer_data'] = Customerdata::where('id', $id)->first();
        $year = date("y");
        $month = date("m");
        $date = date("d");
        $start = date("Y-m-d");
        $number = Ticket::whereBetween('created_at', array($start, $start))->get();
        $number = count($number)+1;
        $data['ticket_no'] = "TCT".$year.$month.$date.sprintf("%04d", $number);
        $data['dep_names'] = Marketingperson::groupby('department')->get();
        $data['members'] = Marketingperson::all();
        $data['direction'] = Direction::all();
        $data['priority'] = Priority::all();
        $data['services'] = DB::select("SELECT * FROM servicetypes");
        $data['service_type'] = DB::select("SELECT t1.service_type_name  FROM servicetypes t1
                                    LEFT JOIN service_data t2
                                    ON t1.id = t2.service_id
                                    WHERE t2.customer_id = $id ");
                                            
        $data['add_info'] = DB::select("SELECT description FROM add_infos");
        foreach($data['add_info'] as $com) {
            $complains[] = $com->description;
        }
        $data['information'] = json_encode($complains);

        $data['resolution_type'] = DB::select("SELECT description FROM resolution_type");
        foreach($data['resolution_type'] as $com) {
            $resolution[] = $com->description;
        }
        $data['rt_type'] = json_encode($resolution);

        $data['root_cause'] = DB::select("SELECT description FROM root_causes");
        foreach($data['root_cause'] as $com) {
            $root_cause[] = $com->description;
        }
        $data['r_cause'] = json_encode($root_cause);

        
        return view("ticketing.create_ticket", $data);
    }

    public function manage_ticket() {


        $data = [];
        $data['get_record'] = Ticket::orderby('id', 'desc')->where('ticket_status','=','open')->get();
        $data['dep_names'] = Marketingperson::groupby('department')->get();
        $data['members'] = Marketingperson::all();

        $user_type = Auth::user()->usertype;
        $user_id = Auth::user()->id;
        $where = "";
        if ($user_type == 'User') {
            
            $where .=" AND t1.assigned_to = $user_id AND t1.ticket_status != 'Closed' ";
        }else{
            $where .="AND t1.ticket_status != 'Closed' ";
        }

        $query = "SELECT t1.id,t1.tct_no,t1.ticket_for,t1.created_at,(CASE WHEN t1.flag = 'client' THEN t2.client_name ELSE sn.pop_name END) AS client_name,t2.branch,
                (CASE WHEN us.name IS NOT NUll THEN us.name ELSE 'Unassigned' END) AS assign,
                us.department AS department,
                t1.service_type,
                ROUND(AVG(ROUND(TIME_TO_SEC( TIMEDIFF(IF(restoration_time='0000-00-00 00:00:00',NOW(),t1.restoration_time),t1.created_at))/3600))) AS duration,
                (CASE WHEN t1.ticket_for = 'Primary' THEN dw.pri_pop_name ELSE dw.rdn_pop_name END) AS pop_name,
                (CASE WHEN t1.ticket_for = 'Primary' THEN dw.pri_device_name ELSE dw.rdn_device_name END) AS device_name,
                (CASE WHEN t1.ticket_for = 'Primary' THEN dw.pri_sw_port ELSE dw.rdn_sw_port END) AS sw_port,t1.priority,
                t1.category,t1.sub_category,t1.description,t1.created_by,t1.ticket_status,
                ROUND(TIME_TO_SEC(TIMEDIFF(CURRENT_TIMESTAMP,t1.created_at))/3600 , 2) AS `time`
                FROM tickets t1 
                LEFT JOIN customer_data t2 ON FIND_IN_SET(t2.id,t1.customer_id)
                LEFT JOIN designworks dw ON t2.id = dw.customer_id
                LEFT JOIN users us ON t1.assigned_to = us.id
                LEFT JOIN switchnames sn ON t1.customer_id = sn.id"; 
        //$new_query = $query." WHERE 1=1 AND t1.created_at > CURRENT_DATE - INTERVAL 30 DAY ".$where."GROUP BY t1.id ORDER BY t1.id DESC"; 
        $new_query = $query." WHERE 1=1 ".$where."GROUP BY t1.id ORDER BY t1.id DESC";  

        //dd($new_query);                      

        $data['ticket_rec'] = DB::select($new_query);                        
        /*$data['ticket_rec'] = DB::select("SELECT t1.id,t1.tct_no,t1.created_at,GROUP_CONCAT(t2.client_name) AS client_name,t2.branch,
                                (CASE WHEN us.name IS NOT NUll THEN us.name ELSE 'Unassigned' END) AS assign,
                                us.department AS department,
                                (CASE WHEN t1.ticket_for = 'Primary' THEN dw.pri_pop_name ELSE dw.rdn_pop_name END) AS pop_name,
                                (CASE WHEN t1.ticket_for = 'Primary' THEN dw.pri_device_name ELSE dw.rdn_device_name END) AS device_name,
                                (CASE WHEN t1.ticket_for = 'Primary' THEN dw.pri_sw_port ELSE dw.rdn_sw_port END) AS sw_port,t1.priority,
                                t1.category,t1.sub_category,t1.description,t1.created_by,t1.ticket_status,
                                ROUND(TIME_TO_SEC(TIMEDIFF(CURRENT_TIMESTAMP,t1.created_at))/3600 , 2) AS `time`
                                FROM tickets t1 
                                LEFT JOIN customer_data t2 ON FIND_IN_SET(t2.id,t1.customer_id)
                                LEFT JOIN designworks dw ON t2.id = dw.customer_id
                                LEFT JOIN users us ON t1.assigned_to = us.id 
                                $where
                                GROUP BY t1.id 
                                ORDER BY t1.id DESC");*/
        
        $complains = [];
        $data['pc_name'] = DB::select("SELECT DISTINCT client_name FROM customer_data ORDER BY client_name ASC ");
        foreach($data['pc_name'] as $com) {
            $complains[] = $com->client_name;
        }
        $data['client_nam'] = json_encode($complains);


        return view('ticketing.manage_ticket', $data);
    }

    /************load department**********/
    public function load_department(){
        $data = DB::select("SELECT DISTINCT department FROM users");
        return json_encode($data);
    }

    /************load employee**********/
    public function load_employee(Request $request){
        $dept = $request->dept;
        $data = DB::select("SELECT id,name FROM users WHERE department ='$dept' ");
        return json_encode($data);
    }

    /**********ticket assign************/
    public function ticket_assign(Request $request){
        $member_name = $request->member_name;
        $department = $request->dep_name;
        $ticket_id = $request->ticket_id;

        
        
        

        $ticket = "(";
        
        for ($i=0; $i < count($ticket_id); $i++) { 
            $ticket .= '\''.$ticket_id[$i].'\',';
        }
        
        $ticket = substr($ticket,0,-1).")";

        $cat_list = DB::update("UPDATE tickets SET assigned_to = '$member_name', assigned_dept = '$department'
                                WHERE id IN $ticket");

        /*$assign = new Assignlog;
        $assigned_row = [];

        for ($i = 0; $i < count($ticket_id); $i++) {
            $assigned_row[] = new  Assignlog([
                'assigned_from' => Auth::user()->id,
                'assigned_to' => $member_name,
                'tct_id' => $ticket_id[$i],
            ]);
        }

        $assign->assigned_row()->saveMany($assigned_row);*/
        for ($i = 0; $i < count($ticket_id); $i++) {
            $assign = new Assignlog;
            $assign->assigned_from = Auth::user()->id;
            $assign->assigned_to = $member_name;
            $assign->tct_id = $ticket_id[$i];
            $assign->save();
        }

        $all_data = DB::select("SELECT id,priority,tct_no FROM tickets WHERE priority = 'High' AND id IN $ticket");
        
        
        $tct_all = [];
        foreach ($all_data as $value) {
            $tct_all[] = $value->tct_no;
        }

        $length = count($tct_all);
        

        $tct_no =  implode(",",$tct_all);

        $message = $tct_no." this tickets are high priority";
        /*****send sms****/
        $data = DB::select("SELECT mobile,email FROM users WHERE `name` ='$member_name' AND department = '$department'");

        $mobile = "";
        $email = "";
        foreach ($data as $value) {
            $mobile = $value->mobile;
            $email = $value->email;
        }
        $msg=array();
        
        $msg[]=array(
          'recipient'  => $mobile,
          'mask'       => 'NOC-CRM',
          'message'    => $message,
        );
            

        $auth = array(
          'username'    => 'metrocrm',
          'api_key'     => '52b7a614b97865ab7ac751c7aba0f8b6102',
          'api_secret'  => 'b5120a7e11a8801499a0d6da2656dc7f102',
        );

        $fields = array
        (
          'auth'      => $auth,
          'sms_data'  => $msg
        );
         
        $headers = array
        (
          'Content-Type: application/json'
        );

        if ($length >= 1) {

            try
            {
                $ch = curl_init();
                curl_setopt( $ch,CURLOPT_URL, 'http://202.164.208.212/smsnet/bulk/api' );
                curl_setopt( $ch,CURLOPT_POST, true );
                curl_setopt( $ch,CURLOPT_HTTPHEADER, $headers );
                curl_setopt( $ch,CURLOPT_RETURNTRANSFER, true );
                curl_setopt( $ch,CURLOPT_SSL_VERIFYPEER, false );
                curl_setopt( $ch,CURLOPT_POSTFIELDS, json_encode($fields) );
                $result = curl_exec($ch );
                curl_close( $ch );

                //print_r(json_decode($result));
            }
            catch( Exception $e)
            {
                $strResponse = "";
                $strErrorCode = $e->getCode();
                $strErrorMessage = $e->getMessage();
                print_r($arrCurlInfo, $strErrorCode, $strErrorMessage);
                die;
            }
           
        }
        /******end send sms*****/



        return Response::json(array('success' => true), 200);
        // echo $data;
        exit;
    }

    /**********ticket assign to************/
    public function ticket_assign_to(Request $request){
        $member_name = $request->member_name;
        $department = $request->dep_name;
        $id = $request->ticket_id;

       

        $cat_list = DB::update("UPDATE tickets SET assigned_to = '$member_name', assigned_dept = '$department'
                                WHERE id = '$id' ");
        $assign = new Assignlog;
        $assign->assigned_from = Auth::user()->id;
        $assign->assigned_to = $member_name;
        $assign->tct_id = $id;
        $assign->save();

        /*****send sms****/
        $data = DB::select("SELECT mobile,email FROM users WHERE `name` ='$member_name' AND department = '$department'");
        $tct = DB::select("SELECT id,priority FROM tickets WHERE tct_no = '$id'");
        
        $priority = "";
        foreach ($tct as $value) {
            $priority = $value->priority;
        }
        $mobile = "";
        $email = "";
        foreach ($data as $value) {
            $mobile = $value->mobile;
            $email = $value->email;
        }

        $message = $id." this tickets are high priority";
        $msg=array();
        
        $msg[]=array(
          'recipient'  => $mobile,
          'mask'       => 'NOC-CRM',
          'message'    => $message,
        );
            

        $auth = array(
          'username'    => 'metrocrm',
          'api_key'     => '52b7a614b97865ab7ac751c7aba0f8b6102',
          'api_secret'  => 'b5120a7e11a8801499a0d6da2656dc7f102',
        );

        $fields = array
        (
          'auth'      => $auth,
          'sms_data'  => $msg
        );
         
        $headers = array
        (
          'Content-Type: application/json'
        );

        if ($priority == "High") {

            try
            {
                $ch = curl_init();
                curl_setopt( $ch,CURLOPT_URL, 'http://202.164.208.212/smsnet/bulk/api' );
                curl_setopt( $ch,CURLOPT_POST, true );
                curl_setopt( $ch,CURLOPT_HTTPHEADER, $headers );
                curl_setopt( $ch,CURLOPT_RETURNTRANSFER, true );
                curl_setopt( $ch,CURLOPT_SSL_VERIFYPEER, false );
                curl_setopt( $ch,CURLOPT_POSTFIELDS, json_encode($fields) );
                $result = curl_exec($ch );
                curl_close( $ch );

                //print_r(json_decode($result));
            }
            catch( Exception $e)
            {
                $strResponse = "";
                $strErrorCode = $e->getCode();
                $strErrorMessage = $e->getMessage();
                print_r($arrCurlInfo, $strErrorCode, $strErrorMessage);
                die;
            }
           
        }
        /******end send sms*****/
        $role = Auth::user()->role;
        return Response::json(array('success' => true,'role'=>$role ), 200);
        // echo $data;
        exit;
    }


    // insert ticket data
    public function create_customer_ticket(Request $request) {

        $year = date("y");
        $month = date("m");
        $date = date("d");
        $start = date("Y-m-d");
        $new_start = $start." 00:00:00";
        $new_end = $start." 23:59:59";
        $number = Ticket::whereBetween('created_at', array($new_start, $new_end))->get();
        $number = count($number)+1;
        $ticket_no = "TCT".$year.$month.$date.sprintf("%04d", $number);
        $ticket_date = date("Y-m-d h:i:s");
        $service_type = $_POST['service_type'];
        if ($service_type > 0) {
           $service_type= implode(",",$service_type);
        }
        
        $reset = $_POST['reset'];
        if ($service_type > 0) {
           $reset = implode(",",$reset);
        }
        
        //dd($service_type);
        $ticket = new Ticket;
        $ticket->customer_id = $_POST['client_id'];
        $ticket->sw_port_connected = $_POST['sw_port_connected'];
        $ticket->mac_found = $_POST['mac_found'];
        $ticket->cp_type = $_POST['cp_type'];
        $ticket->tct_no = $ticket_no;
        $ticket->service_type = $service_type;
        $ticket->category = $_POST['ticket_category'];
        $ticket->sub_category = $_POST['ticket_sub_category'];
        $ticket->priority = $_POST['ticket_priority'];
        $ticket->direction = $_POST['ticket_direction'];
        
        $ticket->description = $_POST['ticket_description'];
        $ticket->converter_type = $_POST['converter_type'];
        $ticket->cp_led_type = $_POST['cp_led_type'];
        $ticket->reset = $reset;
        $ticket->ticket_for = $_POST['ticket_for'];
        $ticket->source = $_POST['source'];
        $ticket->ticket_status = $_POST['status'];
        $ticket->attached_url = $_POST["file_url"];
        $ticket->power = $_POST["power"];
        $ticket->note_1 = $_POST['note_1'];
        $ticket->created_by = Auth::user()->name;
        $ticket->refer_tct = $_POST['refer_tct'];
        $ticket->trouble_status = $_POST['trouble_status'];

        $ticket->latitude = $_POST['latitude'];
        $ticket->longitude = $_POST['longitude'];
        $ticket->address = $_POST['address'];
        $ticket->cable_id = $_POST['cable_id'];
        $ticket->work_details = $_POST['work_details'];
        $ticket->new_fusion = $_POST['new_fusion'];
        $ticket->cable_sequence_in = $_POST['cable_sequence_in'];
        $ticket->cable_sequence_out = $_POST['cable_sequence_out'];
        $ticket->fiber_reading_in = $_POST['fiber_reading_in'];
        $ticket->fiber_sequence_in = $_POST['fiber_sequence_in'];
        $ticket->fiber_sequence_out = $_POST['fiber_sequence_out'];
        $ticket->fiber_reading_out = $_POST['fiber_reading_out'];
        $ticket->fiber_sequence_i = $_POST['fiber_sequence_i'];
        $ticket->fiber_sequence_o = $_POST['fiber_sequence_o'];

        $ticket->save();

        $last_id = $ticket->id;

        /***********ticket log**********/

        $tct_log = new Ticketlog;
        $tct_log->customer_id = $_POST['client_id'];
        $tct_log->sw_port_connected = $_POST['sw_port_connected'];
        $tct_log->mac_found = $_POST['mac_found'];
        $tct_log->cp_type = $_POST['cp_type'];
        $tct_log->tct_no = $ticket_no;
        $tct_log->service_type = $service_type;
        $tct_log->category = $_POST['ticket_category'];
        $tct_log->sub_category = $_POST['ticket_sub_category'];
        $tct_log->priority = $_POST['ticket_priority'];
        $tct_log->direction = $_POST['ticket_direction'];
        
        $tct_log->description = $_POST['ticket_description'];
        $tct_log->converter_type = $_POST['converter_type'];
        $tct_log->cp_led_type = $_POST['cp_led_type'];
        $tct_log->reset = $reset;
        $tct_log->ticket_for = $_POST['ticket_for'];
        $ticket->source = $_POST['source'];
        $ticket->ticket_status = $_POST['status'];
        $tct_log->attached_url = $_POST["file_url"];
        $tct_log->power = $_POST["power"];
        $tct_log->note_1 = $_POST['note_1'];
        $tct_log->created_by = Auth::user()->name;
        $tct_log->refer_tct = $_POST['refer_tct'];
        $tct_log->trouble_status = $_POST['trouble_status'];

        $ticket->latitude = $_POST['latitude'];
        $ticket->longitude = $_POST['longitude'];
        $ticket->address = $_POST['address'];
        $ticket->cable_id = $_POST['cable_id'];
        $ticket->work_details = $_POST['work_details'];
        $ticket->new_fusion = $_POST['new_fusion'];
        $ticket->cable_sequence_in = $_POST['cable_sequence_in'];
        $ticket->cable_sequence_out = $_POST['cable_sequence_out'];
        $ticket->fiber_reading_in = $_POST['fiber_reading_in'];
        $ticket->fiber_sequence_in = $_POST['fiber_sequence_in'];
        $ticket->fiber_sequence_out = $_POST['fiber_sequence_out'];
        $ticket->fiber_reading_out = $_POST['fiber_reading_out'];
        $ticket->fiber_sequence_i = $_POST['fiber_sequence_i'];
        $ticket->fiber_sequence_o = $_POST['fiber_sequence_o'];
        
        $tct_log->save();

        /***********ticket log**********/

        $ticket_id = $ticket->tct_no;
        $time = DB::select("SELECT created_at FROM tickets WHERE id = '$ticket->id'");
        //dd($time);
        $date_time = "";
        foreach ($time as $value) {
           $date_time = $value->created_at;
        }

        // $data = "<h4>Client added to the primary phase successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $ticket->id), 200);

        return Response::json(array('success' => true, 'data' => $_POST,'ticket_id'=>$ticket_id,'last_insert_id' => $last_id,'date' => $date_time), 200);
        // echo $data;
        exit;

    }

    public function create_nonexist_customer_ticket(Request $request) {

        $year = date("y");
        $number = Customerdata::where('area_code', 'NEC')->get();
        $number = count($number)+1;
        $custom_id = "MN".$request->data_area_code.$year.sprintf("%04d", $number);

        $cus_data = new Customerdata;

        $cus_data->client_id = $custom_id;
        $cus_data->area_code = 'NEC';
        $cus_data->client_name = $request->client_name;
        $cus_data->save();

        $client_id = $cus_data->id;


        $year = date("y");
        $month = date("m");
        $date = date("d");
        $start = date("Y-m-d");
        $new_start = $start." 00:00:00";
        $new_end = $start." 23:59:59";
        $number = Ticket::whereBetween('created_at', array($new_start, $new_end))->get();
        $number = count($number)+1;
        $ticket_no = "TCT".$year.$month.$date.sprintf("%04d", $number);
        $ticket_date = date("Y-m-d h:i:s");
        $service_type = $_POST['service_type'];
        if ($service_type > 0) {
           $service_type= implode(",",$service_type);
        }
        
        $reset = $_POST['reset'];
        if ($service_type > 0) {
           $reset = implode(",",$reset);
        }


        
        //dd($service_type);
        $ticket = new Ticket;
        $ticket->customer_id = $client_id;
        $ticket->sw_port_connected = $_POST['sw_port_connected'];
        $ticket->mac_found = $_POST['mac_found'];
        $ticket->cp_type = $_POST['cp_type'];
        $ticket->tct_no = $ticket_no;
        $ticket->service_type = $service_type;
        $ticket->category = $_POST['ticket_category'];
        $ticket->sub_category = $_POST['ticket_sub_category'];
        $ticket->priority = $_POST['ticket_priority'];
        $ticket->direction = $_POST['ticket_direction'];
        
        $ticket->description = $_POST['ticket_description'];
        $ticket->converter_type = $_POST['converter_type'];
        $ticket->cp_led_type = $_POST['cp_led_type'];
        $ticket->reset = $reset;
        $ticket->ticket_for = $_POST['ticket_for'];
        $ticket->source = $_POST['source'];
        $ticket->ticket_status = $_POST['status'];
        $ticket->attached_url = $_POST["file_url"];
        $ticket->power = $_POST["power"];
        $ticket->note_1 = $_POST['note_1'];
        $ticket->created_by = Auth::user()->name;
        $ticket->refer_tct = $_POST['refer_tct'];
        $ticket->trouble_status = $_POST['trouble_status'];

        $ticket->latitude = $_POST['latitude'];
        $ticket->longitude = $_POST['longitude'];
        $ticket->address = $_POST['address'];
        $ticket->cable_id = $_POST['cable_id'];
        $ticket->work_details = $_POST['work_details'];
        $ticket->new_fusion = $_POST['new_fusion'];
        $ticket->cable_sequence_in = $_POST['cable_sequence_in'];
        $ticket->cable_sequence_out = $_POST['cable_sequence_out'];
        $ticket->fiber_reading_in = $_POST['fiber_reading_in'];
        $ticket->fiber_sequence_in = $_POST['fiber_sequence_in'];
        $ticket->fiber_sequence_out = $_POST['fiber_sequence_out'];
        $ticket->fiber_reading_out = $_POST['fiber_reading_out'];
        $ticket->fiber_sequence_i = $_POST['fiber_sequence_i'];
        $ticket->fiber_sequence_o = $_POST['fiber_sequence_o'];

        $ticket->save();

        $last_id = $ticket->id;

        /***********ticket log**********/

        $tct_log = new Ticketlog;
        $tct_log->customer_id = $client_id;
        $tct_log->sw_port_connected = $_POST['sw_port_connected'];
        $tct_log->mac_found = $_POST['mac_found'];
        $tct_log->cp_type = $_POST['cp_type'];
        $tct_log->tct_no = $ticket_no;
        $tct_log->service_type = $service_type;
        $tct_log->category = $_POST['ticket_category'];
        $tct_log->sub_category = $_POST['ticket_sub_category'];
        $tct_log->priority = $_POST['ticket_priority'];
        $tct_log->direction = $_POST['ticket_direction'];
        
        $tct_log->description = $_POST['ticket_description'];
        $tct_log->converter_type = $_POST['converter_type'];
        $tct_log->cp_led_type = $_POST['cp_led_type'];
        $tct_log->reset = $reset;
        $tct_log->ticket_for = $_POST['ticket_for'];
        $ticket->source = $_POST['source'];
        $ticket->ticket_status = $_POST['status'];
        $tct_log->attached_url = $_POST["file_url"];
        $tct_log->power = $_POST["power"];
        $tct_log->note_1 = $_POST['note_1'];
        $tct_log->created_by = Auth::user()->name;
        $tct_log->refer_tct = $_POST['refer_tct'];
        $tct_log->trouble_status = $_POST['trouble_status'];

        $ticket->latitude = $_POST['latitude'];
        $ticket->longitude = $_POST['longitude'];
        $ticket->address = $_POST['address'];
        $ticket->cable_id = $_POST['cable_id'];
        $ticket->work_details = $_POST['work_details'];
        $ticket->new_fusion = $_POST['new_fusion'];
        $ticket->cable_sequence_in = $_POST['cable_sequence_in'];
        $ticket->cable_sequence_out = $_POST['cable_sequence_out'];
        $ticket->fiber_reading_in = $_POST['fiber_reading_in'];
        $ticket->fiber_sequence_in = $_POST['fiber_sequence_in'];
        $ticket->fiber_sequence_out = $_POST['fiber_sequence_out'];
        $ticket->fiber_reading_out = $_POST['fiber_reading_out'];
        $ticket->fiber_sequence_i = $_POST['fiber_sequence_i'];
        $ticket->fiber_sequence_o = $_POST['fiber_sequence_o'];
        
        $tct_log->save();

        /***********ticket log**********/

        $ticket_id = $ticket->tct_no;
        $time = DB::select("SELECT created_at FROM tickets WHERE id = '$ticket->id'");
        //dd($time);
        $date_time = "";
        foreach ($time as $value) {
           $date_time = $value->created_at;
        }

        // $data = "<h4>Client added to the primary phase successfully</h4>";
        // return Response::json(array('success' => true, 'last_insert_id' => $ticket->id), 200);

        return Response::json(array('success' => true, 'data' => $_POST,'ticket_id'=>$ticket_id,'last_insert_id' => $last_id,'date' => $date_time), 200);
        // echo $data;
        exit;

    }


    /********* priority *****/
    public function create_priority(Request $request) {
        $data = [];
        $action = Input::get('submit', 'none');

        if($action == "Submit") {
            $this->validate($request, [
                'name'   => 'required|min:2|max:20',
                'description' => 'max:255|min:5'
            ]);

            $priority = new Priority;
            $priority->name = $request->name;
            $priority->description = $request->description;
            $priority->created_by = Auth::user()->name;
            $priority->save();

            return redirect('manage-priority')->with('flash_msg', 'priority added successfully');
        }

        return view('customer.priority.create_priority', $data);
    }
    public function edit_priority($id){
        
        $data = DB::table('priority')->where('id','=',$id)->get()->first();
        return view('customer.priority.edit_priority',compact('data'));

    }
    public function update_priority(Request $request,$id){
        $this->validate($request, [
                'name'   => 'required|min:2|max:20',
                'description' => 'max:255|min:5',
            ]);
            
            $priority = Priority::find($id);
            $priority->name = $request->name;
            $priority->description = $request->description;
            $priority->updated_by = Auth::user()->name;
            $priority->save();
            return redirect('manage-priority')->with('flash_msg', 'priority Updated successfully');
    }
    public function delete_priority($id){
        $table = Priority::find($id);
        $table->delete();
        return redirect('manage-priority')->with('flash_msg', 'priority Deleted successfully');
    }

    public function manage_priority() {
        $data = [];
        $data['get_record'] = Priority::all();
        return view('customer.priority.manage_priority', $data);
    }
    /********* end priority *****/


    /********* direction *****/
    public function create_direction(Request $request) {
        $data = [];
        $action = Input::get('submit', 'none');

        if($action == "Submit") {
            $this->validate($request, [
                'name'   => 'required|min:2|max:20',
                'description' => 'max:255|min:5'
            ]);

            $direction = new Direction;
            $direction->name = $request->name;
            $direction->description = $request->description;
            $direction->created_by = Auth::user()->name;
            $direction->save();

            return redirect('manage-direction')->with('flash_msg', 'Direction added successfully');
        }

        return view('customer.direction.create_direction', $data);
    }
    public function edit_direction($id){
        
        $data = DB::table('direction')->where('id','=',$id)->get()->first();
        return view('customer.direction.edit_direction',compact('data'));

    }
    public function update_direction(Request $request,$id){
        $this->validate($request, [
                'name'   => 'required|min:2|max:20',
                'description' => 'max:255|min:5',
            ]);
            
            $direction = Direction::find($id);
            $direction->name = $request->name;
            $direction->description = $request->description;
            $direction->updated_by = Auth::user()->name;
            $direction->save();
            return redirect('manage-direction')->with('flash_msg', 'Direction Updated successfully');
    }
    public function delete_direction($id){
        $table = Direction::find($id);
        $table->delete();
        return redirect('manage-direction')->with('flash_msg', 'Direction Deleted successfully');
    }

    public function manage_direction() {
        $data = [];
        $data['get_record'] = Direction::all();
        return view('customer.direction.manage_direction', $data);
    }
    /********* end direction *****/

    /********* ac power status *****/
    public function create_ac_power_status(Request $request) {
        $data = [];
        $data['pops'] = DB::select("SELECT * FROM switchnames GROUP BY pop_name ORDER BY pop_name");
        $action = Input::get('submit', 'none');

        if($action == "Submit") {
            $this->validate($request, [
                'pop_name'   => 'required',
                'device_name'   => 'required',
                'port_number'   => 'required'
            ]);

            $ac_power = new Acpowerstatus;
            $ac_power->pop_name = $request->pop_name;
            $ac_power->device_name = $request->device_name;
            $ac_power->port_number = $request->port_number;
            $ac_power->power_backup = $request->power_backup;
            $ac_power->mrtg = $request->mrtg;
            $ac_power->remarks = $request->remarks;
            $ac_power->created_by = Auth::user()->name;
            $ac_power->save();

            return redirect('manage-ac-power-status')->with('flash_msg', 'Ac power status added successfully');
        }

        return view('customer.ac_power_status.create_ac_power_status', $data);
    }
    public function edit_ac_power_status($id){
        $data = [];
        $data['data'] = DB::table('ac_power_status')->where('id','=',$id)->get()->first();
        $data['pops'] = DB::select("SELECT * FROM switchnames GROUP BY pop_name ORDER BY pop_name");
        $data['pop_devices'] = DB::select("SELECT sw_name FROM switchnames ORDER BY sw_name");
        return view('customer.ac_power_status.edit_ac_power_status', $data);

    }
    public function update_ac_power_status(Request $request,$id){
            $this->validate($request, [
                'pop_name'   => 'required',
                'device_name'   => 'required',
                'port_number'   => 'required'
            ]);
            
            $ac_power = Acpowerstatus::find($id);
            $ac_power->pop_name = $request->pop_name;
            $ac_power->device_name = $request->device_name;
            $ac_power->port_number = $request->port_number;
            $ac_power->power_backup = $request->power_backup;
            $ac_power->mrtg = $request->mrtg;
            $ac_power->remarks = $request->remarks;
            $ac_power->updated_by = Auth::user()->name;
            $ac_power->save();
            return redirect('manage-ac-power-status')->with('flash_msg', 'Ac power status Updated successfully');
    }
    public function delete_ac_power_status($id){
        $table = Acpowerstatus::find($id);
        $table->delete();
        return redirect('manage-ac-power-status')->with('flash_msg', 'Data deleted successfully');
    }

    public function manage_ac_power_status() {
        $data = [];
        $data['get_record'] = Acpowerstatus::all();
        return view('customer.ac_power_status.manage_ac_power_status', $data);
    }
    /********* end ac power status *****/

    /********* feed *****/
    public function create_feed(Request $request) {
        $data = [];
        $data['pops'] = DB::select("SELECT * FROM switchnames GROUP BY pop_name ORDER BY pop_name");
        $action = Input::get('submit', 'none');

        if($action == "Submit") {
            $this->validate($request, [
                'pop_name'   => 'required',
                'device_name'   => 'required',
                'feed_with'   => 'required',
                'provider'   => 'required',
                'capacity'   => 'required',
                'port_number'   => 'required'
            ]);

            $feed = new Feed;
            $feed->pop_name = $request->pop_name;
            $feed->device_name = $request->device_name;
            $feed->feed_with = $request->feed_with;
            $feed->provider = $request->provider;
            $feed->capacity = $request->capacity;
            $feed->port_number = $request->port_number;
            $feed->mrtg = $request->mrtg;
            $feed->remarks = $request->remarks;
            $feed->created_by = Auth::user()->name;
            $feed->save();

            return redirect('manage-feed')->with('flash_msg', 'Feed added successfully');
        }

        return view('customer.feed.create_feed', $data);
    }
    public function edit_feed($id) {
        $data = [];
        $data['pops'] = DB::select("SELECT * FROM switchnames GROUP BY pop_name ORDER BY pop_name");
        $data['pop_devices'] = DB::select("SELECT sw_name FROM switchnames ORDER BY sw_name");
        $data['data'] = DB::table('feed')->where('id','=',$id)->get()->first();
        return view('customer.feed.edit_feed', $data);

    }
    public function update_feed(Request $request,$id){
            $this->validate($request, [
                'pop_name'   => 'required',
                'device_name'   => 'required',
                'feed_with'   => 'required',
                'provider'   => 'required',
                'capacity'   => 'required',
                'port_number'   => 'required',
            ]);
            
            $feed = Feed::find($id);
            $feed->pop_name = $request->pop_name;
            $feed->device_name = $request->device_name;
            $feed->feed_with = $request->feed_with;
            $feed->provider = $request->provider;
            $feed->capacity = $request->capacity;
            $feed->port_number = $request->port_number;
            $feed->mrtg = $request->mrtg;
            $feed->remarks = $request->remarks;
            $feed->updated_by = Auth::user()->name;
            $feed->save();
            return redirect('manage-feed')->with('flash_msg', 'Feed Updated successfully');
    }
    public function delete_feed($id){
        $table = Feed::find($id);
        $table->delete();
        return redirect('manage-feed')->with('flash_msg', 'Feed deleted successfully');
    }

    public function manage_feed() {
        $data = [];
        $data['get_record'] = Feed::all();
        return view('customer.feed.manage_feed', $data);
    }
    /********* end feed *****/

    /********* uplink *****/
    public function create_uplink(Request $request) {
        $data = [];
        $data['pops'] = DB::select("SELECT * FROM switchnames GROUP BY pop_name ORDER BY pop_name");
        $action = Input::get('submit', 'none');

        if($action == "Submit") {
            $this->validate($request, [
                'pop_name'   => 'required',
                'device_name'   => 'required',
                'uplink_with'   => 'required',
                'provider'   => 'required',
                'capacity'   => 'required',
                'port_number'   => 'required'
            ]);

            $uplink = new Uplink;
            $uplink->pop_name = $request->pop_name;
            $uplink->device_name = $request->device_name;
            $uplink->uplink_with = $request->uplink_with;
            $uplink->provider = $request->provider;
            $uplink->capacity = $request->capacity;
            $uplink->port_number = $request->port_number;
            $uplink->mrtg = $request->mrtg;
            $uplink->remarks = $request->remarks;
            $uplink->created_by = Auth::user()->name;
            $uplink->save();

            return redirect('manage-uplink')->with('flash_msg', 'Uplink added successfully');
        }

        return view('customer.uplink.create_uplink', $data);
    }
    public function edit_uplink($id){
        $data = [];
        $data['pops'] = DB::select("SELECT * FROM switchnames GROUP BY pop_name ORDER BY pop_name");
        $data['pop_devices'] = DB::select("SELECT sw_name FROM switchnames ORDER BY sw_name");
        $data['data'] = DB::table('uplink')->where('id','=',$id)->get()->first();
        return view('customer.uplink.edit_uplink', $data);

    }
    public function update_uplink(Request $request,$id){
            $this->validate($request, [
                'pop_name'   => 'required',
                'device_name'   => 'required',
                'uplink_with'   => 'required',
                'provider'   => 'required',
                'capacity'   => 'required',
                'port_number'   => 'required'
            ]);
            
            $uplink = Uplink::find($id);
            $uplink->pop_name = $request->pop_name;
            $uplink->device_name = $request->device_name;
            $uplink->uplink_with = $request->uplink_with;
            $uplink->provider = $request->provider;
            $uplink->capacity = $request->capacity;
            $uplink->port_number = $request->port_number;
            $uplink->mrtg = $request->mrtg;
            $uplink->remarks = $request->remarks;
            $uplink->updated_by = Auth::user()->name;
            $uplink->save();
            return redirect('manage-uplink')->with('flash_msg', 'Uplink Updated successfully');
    }
    public function delete_uplink($id){
        $table = Uplink::find($id);
        $table->delete();
        return redirect('manage-uplink')->with('flash_msg', 'Uplink deleted successfully');
    }

    public function manage_uplink() {
        $data = [];
        $data['get_record'] = Uplink::all();
        return view('customer.uplink.manage_uplink', $data);
    }

    /********* end uplink *****/

    /********* Add info *****/
    public function create_info(Request $request) {
        $data = [];
        $action = Input::get('submit', 'none');

        if($action == "Submit") {
            $this->validate($request, [
                
                'description' => 'max:255|min:5'
            ]);

            $priority = new Information;
            
            $priority->description = $request->description;
            $priority->created_by = Auth::user()->name;
            $priority->save();

            return redirect('manage-info')->with('flash_msg', 'Information added successfully');
        }

        return view('customer.addinfo.create_info', $data);
    }
    public function edit_info($id){
        
        $data = DB::table('add_infos')->where('id','=',$id)->get()->first();
        return view('customer.addinfo.edit_addinfo',compact('data'));

    }
    public function update_info(Request $request,$id){
        $this->validate($request, [
                
                'description' => 'max:255|min:5',
            ]);
            
            $priority = Information::find($id);
            
            $priority->description = $request->description;
            $priority->updated_by = Auth::user()->name;
            $priority->save();
            return redirect('manage-info')->with('flash_msg', 'Information Updated successfully');
    }
    public function delete_info($id){
        $table = Information::find($id);
        $table->delete();
        return redirect('manage-info')->with('flash_msg', 'Information Deleted successfully');
    }

    public function manage_info() {
        $data = [];
        $data['get_record'] = Information::all();
        return view('customer.addinfo.manage_addinfo', $data);
    }
    /********* end Add info *****/

    /********* Resolution Type *****/
    public function create_resolution(Request $request) {
        $data = [];
        $action = Input::get('submit', 'none');

        if($action == "Submit") {
            $this->validate($request, [
                
                'description' => 'max:255|min:5'
            ]);

            $resolution = new Resolution;
            
            $resolution->description = $request->description;
            $resolution->created_by = Auth::user()->name;
            $resolution->save();

            return redirect('manage-resolution')->with('flash_msg', 'Resolution Type added successfully');
        }

        return view('customer.resolution.create_resolution', $data);
    }
    public function edit_resolution($id){
        
        $data = DB::table('resolution_type')->where('id','=',$id)->get()->first();
        return view('customer.resolution.edit_resolution',compact('data'));

    }
    public function update_resolution(Request $request,$id){
        $this->validate($request, [
                
                'description' => 'max:255|min:5',
            ]);
            
            $resolution = Resolution::find($id);
            
            $resolution->description = $request->description;
            $resolution->updated_by = Auth::user()->name;
            $resolution->save();
            return redirect('manage-resolution')->with('flash_msg', 'Resolution Type Updated successfully');
    }
    public function delete_resolution($id){
        $table = Resolution::find($id);
        $table->delete();
        return redirect('manage-resolution')->with('flash_msg', 'Resolution Type Deleted successfully');
    }

    public function manage_resolution() {
        $data = [];
        $data['get_record'] = Resolution::all();
        return view('customer.resolution.manage_resolution', $data);
    }
    /********* end Resolution Type *****/

    /********* Root Cause *****/
    public function create_rootcause(Request $request) {
        $data = [];
        $action = Input::get('submit', 'none');

        if($action == "Submit") {
            $this->validate($request, [
                
                'description' => 'max:255|min:5'
            ]);

            $resolution = new Rootcause;
            
            $resolution->description = $request->description;
            $resolution->created_by = Auth::user()->name;
            $resolution->save();

            return redirect('manage-rootcause')->with('flash_msg', 'Root Cause added successfully');
        }

        return view('customer.rootcause.create_rootcause', $data);
    }
    public function edit_rootcause($id){
        
        $data = DB::table('root_causes')->where('id','=',$id)->get()->first();
        return view('customer.rootcause.edit_rootcause',compact('data'));

    }
    public function update_rootcause(Request $request,$id){
        $this->validate($request, [
                
                'description' => 'max:255|min:5',
            ]);
            
            $resolution = Rootcause::find($id);
            
            $resolution->description = $request->description;
            $resolution->updated_by = Auth::user()->name;
            $resolution->save();
            return redirect('manage-rootcause')->with('flash_msg', 'Root Cause Updated successfully');
    }
    public function delete_rootcause($id){
        $table = Rootcause::find($id);
        $table->delete();
        return redirect('manage-rootcause')->with('flash_msg', 'Root Cause Deleted successfully');
    }

    public function manage_rootcause() {
        $data = [];
        $data['get_record'] = Rootcause::all();
        return view('customer.rootcause.manage_rootcause', $data);
    }
    /********* end Root cause *****/

    public function service_wise_cat_load_user(Request $request) {
        $service_name = $request->service_name;
        //
        $service = "(";
        for ($i=0; $i < count($service_name); $i++) { 
            $service .= '\''.$service_name[$i].'\',';
        }
        
        $service = substr($service,0,-1).")";
        

        //$cat_list = Category::where('service_name','IN', $service)->get();
        $cat_list = DB::select("SELECT * FROM category WHERE service_name IN $service"); 
        //dd($cat_list);

        if($cat_list) {
            $option_menu ='<ul>';
            $option_menu.='<option value="">-- Select One --</option>';
            foreach($cat_list as $list) {
                $option_menu.='<option value='.$list->name.'>'.$list->name.'</option>';
            }
            $option_menu .= '</ul>';

            echo $option_menu;
            exit;

        }
        
        echo $option_menu;
        exit;
    }

    public function service_wise_subcat_load_user(Request $request) {
        $category_name = $request->category_name;
        $cat_list = SubCategory::where('category_name', $category_name)->get();
        
        if($cat_list) {
            $option_menu ='<ul>';
            $option_menu.='<option value="">-- Select One --</option>';
            foreach($cat_list as $list) {
                $option_menu.='<option value='.$list->name.'>'.$list->name.'</option>';
            }
            $option_menu .= '</ul>';

            echo $option_menu;
            exit;

        }
        
        echo $option_menu;
        exit;
    }

    public function add_new_service($client_id, $service_id) {
        $data = [];
        $client_id = $client_id;
        $service_id = $service_id;
        $data['service_name'] = Servicetype::where('id', $service_id)->first();
        $data['service_id'] = $service_id;
        
        // hired from edit form ------------------------------
        // basic data
        $data['client_id'] = $client_id;
        $data['area_codes'] = Areacode::all();
        $data['service_types'] = Servicetype::all();
        $data['link_types'] = Linktype::all();
        $data['sub_clients'] = Subclient::all();
        $data['assign'] = Employee::all();
        $data['devices'] = Devicename::all();
        $data['models'] = Devicemodel::all();
        $data['hosts'] = Hostgroup::all();
        $data['switchs'] = Switchname::all();
        $data['marketings'] = Marketingperson::where('department', 'Sales & Marketing')->orderby('name')->get();
        $data['msservices'] = Msservice::all();
        // $data['pops'] = DB::select("SELECT DISTINCT pop_name FROM switchnames ORDER BY pop_name");
        $data['pops'] = DB::select("SELECT * FROM switchnames ORDER BY pop_name");
        $data['pop_devices'] = DB::select("SELECT sw_name FROM switchnames ORDER BY sw_name");

        $data['get_primary'] = Customerdata::where('id', '=', $client_id)->first();

        return view('customer.new_service.add_new_service', $data);
    }

    // delete table row
    public function delete_table_row(Request $request) {
        $id = $request->row_id;
        $table_name = $request->table_name;
        DB::table($table_name)->where('id', $id)->delete();
        echo "Row deleted successfully";
    }

    public function manage_events() {
        $data = [];
        $data['get_record'] = Eventlog::all()->sortBy("start_time");
        return view('customer.eventlog.manage_events', $data);
    }

    public function create_events(Request $request) {

        $data = [];
        $action = Input::get('submit', 'none');

        if($action == "Submit") {
            $this->validate($request, [
                'event_name'   => 'required|min:2|max:20',
                'event_description' => 'required|max:255|min:2',
            ]);

            $eventlog = new Eventlog;
            $eventlog->event_name = $request->event_name;
            $eventlog->event_description = $request->event_description;
            $eventlog->impacted_area = $request->impacted_area;
            $eventlog->start_time = $request->start_time;
            $eventlog->end_time = $request->end_time;
            $eventlog->impact = $request->impact;
            $eventlog->remarks = $request->remarks;
            $eventlog->created_by = Auth::user()->name;
            $eventlog->save();

            return redirect('manage-events')->with('flash_msg', 'Event added successfully');
        }

        return view('customer.eventlog.create_events', $data);

    }

    public function delete_events($id){
        $table = Eventlog::find($id);
        $table->delete();
        return redirect('manage-events')->with('flash_msg', 'Event Deleted Successfully');
    }

    function delete_customers_service($id) {
        $id = $id;

        \App\DesignWork::where('service_data_id', $id)->delete();
        \App\CableWork::where('service_data_id', $id);
        \App\FusionWork::where('service_data_id', $id);
        \App\LinkInformation::where('service_data_id', $id)->delete();
        \App\ServiceData::where('id', $id)->delete();

        return redirect('manage-customer')->with('flash_msg', 'Service deleted successfully');
    }

    public function upload_pop_db(Request $request) {
        if($request->submit) {
            $this->validate($request, [
                'upload_file'   => 'required'
            ]);

            $upload = $request->file('upload_file');
            $filename = $_FILES['upload_file']['name'];
            $ext = pathinfo($filename, PATHINFO_EXTENSION);
            $accept_files = ["csv", "txt", "xlsx"];
            if(!in_array($ext, $accept_files)) {
                return redirect()->route('upload_pop_db')
                ->with('flash_msg', 'Invalid file extension. permitted file is .csv, .txt & .xlsx');
            }

            // get the file
            $upload = $request->file('upload_file');
            $filePath = $upload->getRealPath();

            if($ext == "xlsx" || $ext == "xls") {
                $result = Excel::load($filePath, function($reader) {
                    $reader->all();
                })->get();

                foreach($result as $key => $val) {
                    $pop_data = new Switchname;
                    $pop_data->pop_name = $val->pop;
                    $pop_data->sw_name = $val->device;
                    $pop_data->sw_description = $val->description;
                    $pop_data->sw_ip = $val->ip;
                    $pop_data->sw_location = $val->location;
                    $pop_data->zone = $val->zone;
                    $pop_data->power_status = $val->power_status;
                    $pop_data->sw_remarks = $val->remarks;
                    $pop_data->new_ip = $val->new_ip;
                    $pop_data->created_by = Auth::user()->name;
                    $pop_data->save();
                }
                return redirect('manage-sw-name')->with('flash_msg', 'POP db inserted successfully');

                // catch column count error
                /*if($file_option) {
                    if(count($result[0]) != 2) {
                        return redirect()->route('upload_sms')
                        ->with('flash_msg', 'Column count did not match, please download demo file to upload SMS.');
                    }
                }else {
                    if(count($result[0]) != 1) {
                        return redirect()->route('upload_sms')
                        ->with('flash_msg', 'Column count did not match, please download demo file to upload SMS.');
                    }
                }*/

            }


        }
        return view('customer.switch.upload_pop_db');
    }

    public function dublicate_client_data($client_name=null, $branch=null) {
        $db_data = Customerdata::where('client_name', $client_name)->where('branch', $branch)->first();
        if(!count($db_data)) {
            return false;
        }
        return $db_data;
    }

    public function upload_client_db(Request $request) {

        ini_set("display_errors", 1);
        set_time_limit(10000);
        ini_set('memory_limit', '-1');
        ini_set('upload_max_filesize', '30M');
        ini_set('post_max_size', '200M');
        ini_set('max_input_time', 1000);

        $data = [];
        $data['service_types'] = Servicetype::where('status', 1)->orderby('service_type_name', 'asc')->get();

        if($request->submit) {
            $this->validate($request, [
                'upload_file'   => 'required',
                'service_type'   => 'required',
            ]);

            $i= DB::select("SELECT COUNT(*) AS TOT_DATA FROM customer_data")[0]->TOT_DATA;

            $service_id = Servicetype::where('service_type_name', $request->service_type)->first(['id'])->id;

            $upload = $request->file('upload_file');
            $filename = $_FILES['upload_file']['name'];
            $ext = pathinfo($filename, PATHINFO_EXTENSION);
            $accept_files = ["csv", "txt", "xlsx"];
            if(!in_array($ext, $accept_files)) {
                return redirect()->route('upload_client_db')
                ->with('flash_msg', 'Invalid file extension. permitted file is .xlsx & .xls');
            }

            // get the file
            $upload = $request->file('upload_file');
            $filePath = $upload->getRealPath();
            $result = Excel::load($filePath, function($reader) {
                $reader->all();
            })->get();
            // dd($result);

            if($ext == "xlsx" || $ext == "xls") {
                $result = Excel::load($filePath, function($reader) {
                    $reader->all();
                })->get();

                foreach($result as $key=>$val) {
                    $i++;
                    $year = date("y");
                    $custom_id = "MN".$val->area_code.$year.sprintf("%04d", $i);
                    $data_past = $this->dublicate_client_data($val->client_name, $val->branch);
                    $data_past = array();
                    /*dd($data_past);
                    exit;*/
                    if(count($data_past)) {
                        $cus_data_val = $data_past->id;
                    }
                    else {
                        // insert data to the primary phase
                        $cus_data = new Customerdata;
                        $cus_data->client_id = $custom_id;
                        $cus_data->service_name = $request->service_type;
                        $cus_data->date = date("Y-m-d");
                        $cus_data->advice_no = $val->advice_no;
                        $cus_data->client_name = $val->client_name;
                        $cus_data->area_code = $val->area_code;
                        $cus_data->district = $val->district;
                        $cus_data->service_type = $request->service_type;
                        $cus_data->ert = $val->ert;
                        $cus_data->branch = $val->branch;
                        $cus_data->address = $val->address;
                        $cus_data->design_supervisor = $val->design_supervisor;
                        $cus_data->assign = $val->assign;
                        $cus_data->contact_person_1 = $val->contact_person_1;
                        $cus_data->contact_person_2 = $val->contact_person_2;
                        $cus_data->contact_person_3 = $val->contact_person_3;
                        $cus_data->contact_person_4 = $val->contact_person_4;
                        $cus_data->contact_person_5 = $val->contact_person_5;
                        $cus_data->contact_person_6 = $val->contact_person_6;
                        $cus_data->phone_1 = $val->phone_1;
                        $cus_data->phone_2 = $val->phone_2;
                        $cus_data->phone_3 = $val->phone_3;
                        $cus_data->phone_4 = $val->phone_4;
                        $cus_data->phone_5 = $val->phone_5;
                        $cus_data->phone_6 = $val->phone_6;
                        $cus_data->email_1 = $val->email_1;
                        $cus_data->email_2 = $val->email_2;
                        $cus_data->email_3 = $val->email_3;
                        $cus_data->email_4 = $val->email_4;
                        $cus_data->email_5 = $val->email_5;
                        $cus_data->email_6 = $val->email_6;
                        $cus_data->current_stage = $val->current_stage;
                        $cus_data->marketing_person = $val->marketing_person;
                        $cus_data->primary_contact = $val->primary_contact;
                        $cus_data->created_by = Auth::user()->id;
                        $cus_data->save();

                        $cus_data_val = $cus_data->id;
                    }

                    // insert data to the service data
                    $service_data = new ServiceData;
                    $service_data->customer_id = $cus_data_val;
                    $service_data->service_id = $service_id;
                    $service_data->created_by = Auth::user()->id;
                    $service_data->created_at = date("Y-m-d");
                    $service_data->status = 1;
                    $service_data->save();

                    // insert data to the design phase
                    $design_phase = new DesignWork;
                    $design_phase->service_data_id = $service_data->id;
                    $design_phase->customer_id = $cus_data_val;
                    $design_phase->service_id = $service_id;
                    $design_phase->pri_pop_name = $val->pri_pop_name;
                    $design_phase->pri_device_name = $val->pri_device_name;
                    $design_phase->pri_device_ip = $val->pri_device_ip;
                    $design_phase->pri_sw_port = $val->pri_sw_port;
                    $design_phase->pri_design_remarks = $val->pri_design_remarks;

                    $design_phase->rdn_pop_name = $val->rdn_pop_name;
                    $design_phase->rdn_device_name = $val->rdn_device_name;
                    $design_phase->rdn_device_ip = $val->rdn_device_ip;
                    $design_phase->rdn_sw_port = $val->rdn_sw_port;
                    $design_phase->rdn_design_remarks = $val->rdn_design_remarks;

                    if($request->service_type == "Data" || $request->service_type == "Internet" || $request->service_type == "IPT") {
                        $design_phase->pri_tx_rx_type = $val->pri_tx_rx_type;
                        $design_phase->pri_fibar_plan = $val->pri_fibar_plan;
                        $design_phase->pri_existing_fiber = $val->pri_existing_fiber;
                        $design_phase->pri_existing_fibar_details = $val->pri_existing_fibar_details;
                        $design_phase->pri_implement_as_design = $val->pri_implement_as_design;
                        $design_phase->rdn_tx_rx_type = $val->rdn_tx_rx_type;
                        $design_phase->rdn_fibar_plan = $val->rdn_fibar_plan;
                        $design_phase->rdn_existing_fiber = $val->rdn_existing_fiber;
                        $design_phase->rdn_existing_fibar_details = $val->rdn_existing_fibar_details;
                        $design_phase->rdn_implement_as_design = $val->rdn_implement_as_design;
                    }
                    
                    $design_phase->created_by = Auth::user()->id;
                    $design_phase->save();

                    // insert data to the cable phase
                    if($request->service_type == "Data" || $request->service_type == "Internet" || $request->service_type == "IPT") {
                        $cable_phase = new CableWork;
                        $cable_phase->service_data_id = $service_data->id;
                        $cable_phase->customer_id = $cus_data_val;
                        $cable_phase->service_id = $service_id;
                        $cable_phase->pri_fiber_core = $val->pri_fiber_core;
                        $cable_phase->pri_core_length = $val->pri_core_length;
                        $cable_phase->pri_cable_reading = $val->pri_cable_reading;
                        $cable_phase->rdn_fiber_core = $val->rdn_fiber_core;
                        $cable_phase->rdn_core_length = $val->rdn_core_length;
                        $cable_phase->rdn_cable_reading = $val->rdn_cable_reading;
                        $cable_phase->created_by = Auth::user()->id;
                        $cable_phase->save();
                    }

                    // insert data to the fusion work
                    if($request->service_type == "Data" || $request->service_type == "Internet" || $request->service_type == "IPT") {
                        $fusion_work = new FusionWork;
                        $fusion_work->service_data_id = $service_data->id;
                        $fusion_work->customer_id = $cus_data_val;
                        $fusion_work->service_id = $service_id;
                        $fusion_work->pri_fpc_tag = $val->pri_fpc_tag;
                        $fusion_work->pri_utp_tag = $val->pri_utp_tag;
                        $fusion_work->pri_ifc_nos = $val->pri_ifc_nos;
                        $fusion_work->pri_dist_boom_cable = $val->pri_dist_boom_cable;
                        $fusion_work->pri_dist_boom_cable_details = $val->pri_dist_boom_cable_details;
                        $fusion_work->pri_device_name_1 = $val->pri_device_name_1;
                        $fusion_work->pri_device_model_1 = $val->pri_device_model_1;
                        $fusion_work->pri_device_name_2 = $val->pri_device_name_2;
                        $fusion_work->pri_device_model_2 = $val->pri_device_model_2;
                        $fusion_work->pri_device_name_3 = $val->pri_device_name_3;
                        $fusion_work->pri_device_model_3 = $val->pri_device_model_3;
                        $fusion_work->pri_device_name_4 = $val->pri_device_name_4;
                        $fusion_work->pri_device_model_4 = $val->pri_device_model_4;
                        $fusion_work->rdn_fpc_tag = $val->rdn_fpc_tag;
                        $fusion_work->rdn_utp_tag = $val->rdn_utp_tag;
                        $fusion_work->rdn_ifc_nos = $val->rdn_ifc_nos;
                        $fusion_work->rdn_dist_boom_cable = $val->rdn_dist_boom_cable;
                        $fusion_work->rdn_dbx_fusion_by = $val->rdn_dist_boom_cable_details;
                        $fusion_work->rdn_cp_fusion_by = $val->data_rdn_cp_fusion_by;
                        $fusion_work->rdn_other_fusion_by = $val->data_rdn_other_fusion_by;
                        $fusion_work->rdn_fusion_work_ert = $val->data_rdn_fusion_work_ert;
                        $fusion_work->rdn_fusion_imp_supervisior = $val->data_rdn_fusion_imp_supervisior;
                        $fusion_work->rdn_fusion_tec_supervisor = $val->data_rdn_fusion_tec_supervisor;
                        $fusion_work->rdn_fusion_work_assign = $val->data_rdn_fusion_work_assign;
                        $fusion_work->rdn_dist_boom_cable_details = $val->data_rdn_dist_boom_cable_details;
                        $fusion_work->rdn_device_name_1 = $val->rdn_device_name_1;
                        $fusion_work->rdn_device_name_2 = $val->rdn_device_name_2;
                        $fusion_work->rdn_device_name_3 = $val->rdn_device_name_3;
                        $fusion_work->rdn_device_name_4 = $val->rdn_device_name_4;
                        $fusion_work->rdn_device_model_1 = $val->rdn_device_model_1;
                        $fusion_work->rdn_device_model_2 = $val->rdn_device_model_2;
                        $fusion_work->rdn_device_model_3 = $val->rdn_device_model_3;
                        $fusion_work->rdn_device_model_4 = $val->rdn_device_model_4;
                        $fusion_work->created_by = Auth::user()->id;
                        $fusion_work->save();
                    }

                    // insert data to the link phase
                    $link_work = new LinkInformation;
                    $link_work->service_data_id = $service_data->id;
                    $link_work->customer_id = $cus_data_val;
                    $link_work->service_id = $service_id;
                    $link_work->pri_link_type = $val->pri_link_type;
                    $link_work->rdn_link_type = $val->rdn_link_type;
                    $link_work->pri_ip = $val->pri_ip;
                    $link_work->pri_sm = $val->pri_sm;
                    $link_work->pri_gw = $val->pri_gw;
                    $link_work->rdn_ip = $val->rdn_ip;
                    $link_work->rdn_sm = $val->rdn_sm;
                    $link_work->rdn_gw = $val->rdn_gw;
                    $link_work->pri_valid_id = $val->pri_vlan_id;
                    $link_work->rdn_valid_id = $val->rdn_vlan_id;
                    $link_work->pri_bw = $val->pri_bw;
                    $link_work->pri_bw_type = $val->pri_bw_type;
                    $link_work->pri_routed_ip = $val->pri_routed_ip;
                    $link_work->pri_cp_ip = $val->pri_cp_ip;
                    $link_work->pri_host_group = $val->pri_host_group;
                    $link_work->pri_monitoring_ip = $val->pri_monitoring_ip;
                    $link_work->pri_link_remarks = $val->pri_link_remarks;
                    $link_work->pri_ac_status = $val->pri_ac_status;
                    $link_work->pri_commissioning_date = $val->pri_commissioning_date;
                    $link_work->rdn_bw = $val->rdn_bw;
                    $link_work->rdn_bw_type = $val->rdn_bw_type;
                    $link_work->rdn_routed_ip = $val->rdn_routed_ip;
                    $link_work->rdn_cp_ip = $val->rdn_cp_ip;
                    $link_work->rdn_host_group = $val->rdn_host_group;
                    $link_work->rdn_link_remarks = $val->rdn_link_remarks;
                    $link_work->rdn_ac_status = $val->rdn_ac_status;
                    $link_work->rdn_commissioning_date = $val->rdn_commissioning_date;
                    $link_work->pri_source_location = $val->pri_source_location;
                    $link_work->pri_destination_location = $val->pri_destination_location;
                    $link_work->pri_link_provider = $val->pri_link_provider;
                    $link_work->rdn_source_location = $val->rdn_source_location;
                    $link_work->rdn_destination_location = $val->rdn_destination_location;
                    $link_work->rdn_link_provider = $val->rdn_link_provider;

                    if($request->service_type != "upstream-internet") {
                        $link_work->pri_radio_slave_ip = $val->pri_radio_slave_ip;
                        $link_work->pri_radio_master_ip = $val->pri_radio_master_ip;
                        $link_work->rdn_radio_slave_ip = $val->rdn_radio_slave_ip;
                        $link_work->rdn_radio_master_ip = $val->rdn_radio_master_ip;
                    }

                    if($request->service_type == "Internet" || $request->service_type == "backbone-feed" || $request->service_type == "backbone-uplink" || $request->service_type == "Content") {
                        $link_work->pri_bandwidth_manager = $val->pri_bandwidth_manager;
                        $link_work->rdn_bandwidth_manager = $val->rdn_bandwidth_manager;
                    }

                    if($request->service_type == "IPT") {
                        $link_work->pri_hosted_server_ip = $val->pri_hosted_server_ip;
                        $link_work->pri_number_of_channel = $val->pri_number_of_channel;
                        $link_work->pri_number = $val->pri_number;
                        $link_work->rdn_hosted_server_ip = $val->rdn_hosted_server_ip;
                        $link_work->rdn_number_of_channel = $val->rdn_number_of_channel;
                        $link_work->rdn_number = $val->rdn_number;
                    }
                    $link_work->created_by = Auth::user()->id;
                    $link_work->save();

                    // insert data to the content table
                    if($request->service_type == "Content") {
                        $table_one = new Contenttableone;
                        $table_one->service_data_id = $service_data->id;
                        $table_one->customer_id = $cus_data_val;
                        $table_one->service_id = $service_id;
                        $table_one->connected_point = $val->connected_point;
                        $table_one->source_ip = $val->source_ip;
                        $table_one->destination_ip = $val->destination_ip;
                        $table_one->bandwith = $val->bandwith;
                        $table_one->poc = $val->poc;
                        $table_one->remarks = $val->remarks;
                        $table_one->save();

                        $table_two = new Contenttabletwo;
                        $table_two->service_data_id = $service_data->id;
                        $table_two->customer_id = $cus_data_val;
                        $table_two->service_id = $service_id;
                        $table_two->device = $val->device;
                        $table_two->owned_by = $val->owned_by;
                        $table_two->managed_by = $val->managed_by;
                        $table_two->remarks = $val->tbl2_remarks;
                        $table_two->save();
                    }

                    // insert data to the upstream-internet
                    if($request->service_type == "upstream-internet") {
                        $table_thre = new Upstreaminternet;
                        $table_thre->service_data_id = $service_data->id;
                        $table_thre->customer_id = $cus_data_val;
                        $table_thre->service_id = $service_id;
                        $table_thre->device = $val->device;
                        $table_thre->interface = $val->interface;
                        $table_thre->mrtg = $val->mrtg;
                        $table_thre->remarks = $val->remarks;
                        $table_thre->save();
                    }
                }
                return redirect('manage-customer')->with('flash_msg', 'Client db inserted successfully');
            }
            else {
                return redirect()->route('upload_client_db')
                ->with('flash_msg', 'Have some problem, contact with your admin');
            }
        }
        return view('customer.upload_client_db', $data);

    }

    public function all_pop_db() {
        $data = [];
        $data['get_record'] = Switchname::all();
        return view('customer.switch.all_pop_db', $data);
    }

    /******load district***********/

    public function load_client_district(Request $request){
        $client_name = $request->client_name;

        $district = DB::select("SELECT DISTINCT district FROM customer_data WHERE client_name = '$client_name' ORDER BY district ASC ");

        return json_encode($district);

    }

    public function load_client_branch(Request $request){
        $client_name = $request->client_name;
        $c_district = $request->c_district;

        $branch = DB::select("SELECT DISTINCT branch FROM customer_data WHERE client_name = '$client_name' AND district = '$c_district' ORDER BY branch ASC");

        return json_encode($branch);

    }

    public function change_user_pass(Request $request) {
        $id = $request->user_id;
        $password = $request->password;

        $change_pass = User::find($id);
        $change_pass->password = bcrypt($password);
        $change_pass->save();
        return redirect('manage-marketing-person')->with('flash_msg', 'Password changed successfully. Updated password is: '.$password);
    }

}
