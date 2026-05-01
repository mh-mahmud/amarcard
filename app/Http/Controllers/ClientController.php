<?php

namespace App\Http\Controllers;
use DB;
use Auth;
use Hash;
use Response;
use App\User;
use App\Ticket;
use App\Ticketlog;
use App\Marketingperson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;

class ClientController extends Controller
{
    public function index() {
    	return view('client_portal.home');
    }

    public function client_support_ticket() {
        
        $data = [];		
        // $data['client_id'] = $id;
        // $data['customer_data'] = Customerdata::where('id', $id)->first();
        // $year = date("y");
        // $month = date("m");
        // $date = date("d");
        // $start = date("Y-m-d");
        // $number = Ticket::whereBetween('created_at', array($start, $start))->get();
        // $number = count($number)+1;
        // $data['ticket_no'] = "TCT".$year.$month.$date.sprintf("%04d", $number);
        // $data['dep_names'] = Marketingperson::groupby('department')->get();
        // $data['members'] = Marketingperson::all();

        
        return view("client_portal.client_support_ticket", $data);
    }

    // insert ticket data
    public function create_client_ticket(Request $request) {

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
        // $ticket->priority = $_POST['ticket_priority'];
        // $ticket->direction = $_POST['ticket_direction'];
        
        $ticket->description = $_POST['ticket_description'];
        $ticket->converter_type = $_POST['converter_type'];
        $ticket->cp_led_type = $_POST['cp_led_type'];
        $ticket->reset = $reset;
        $ticket->ticket_for = $_POST['ticket_for'];
        // $ticket->source = $_POST['source'];
        $ticket->source = "Client Portal";
        $ticket->ticket_status = "Open";
        $ticket->attached_url = $_POST["file_url"];
        $ticket->power = $_POST["power"];
        // $ticket->note_1 = $_POST['note_1'];
        $ticket->created_by = Auth::user()->name;
        // $ticket->refer_tct = $_POST['refer_tct'];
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
        // $tct_log->priority = $_POST['ticket_priority'];
        // $tct_log->direction = $_POST['ticket_direction'];
        
        $tct_log->description = $_POST['ticket_description'];
        $tct_log->converter_type = $_POST['converter_type'];
        $tct_log->cp_led_type = $_POST['cp_led_type'];
        $tct_log->reset = $reset;
        $tct_log->ticket_for = $_POST['ticket_for'];
        // $ticket->source = $_POST['source'];
        $ticket->ticket_status = "Open";
        $tct_log->attached_url = $_POST["file_url"];
        $tct_log->power = $_POST["power"];
        // $tct_log->note_1 = $_POST['note_1'];
        $tct_log->created_by = Auth::user()->name;
        // $tct_log->refer_tct = $_POST['refer_tct'];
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

    public function manage_support_ticket() {

        $data = [];
        $data['get_record'] = Ticket::orderby('id', 'desc')->where('ticket_status','=','open')->get();
        $data['dep_names'] = Marketingperson::groupby('department')->get();
        $data['members'] = Marketingperson::all();

        $data['ticket_rec'] = DB::select("SELECT t1.id,t1.tct_no,t1.created_at,GROUP_CONCAT(t2.client_name) AS client_name,t2.branch,
                                (CASE WHEN t1.ticket_for = 'Primary' THEN dw.pri_pop_name ELSE dw.rdn_pop_name END) AS pop_name,
                                (CASE WHEN t1.ticket_for = 'Primary' THEN dw.pri_device_name ELSE dw.rdn_device_name END) AS device_name,
                                (CASE WHEN t1.ticket_for = 'Primary' THEN dw.pri_sw_port ELSE dw.rdn_sw_port END) AS sw_port,t1.priority,
                                t1.category,t1.sub_category,t1.description,t1.created_by,t1.ticket_status,
                                ROUND(TIME_TO_SEC(TIMEDIFF(CURRENT_TIMESTAMP,t1.created_at))/3600 , 2) AS `time`
                                FROM tickets t1 
                                LEFT JOIN customer_data t2 ON FIND_IN_SET(t2.id,t1.customer_id)
                                LEFT JOIN designworks dw ON t2.id = dw.customer_id 
                                WHERE t1.created_by='".Auth::user()->name."'
                                GROUP BY t1.id 
                                ORDER BY t1.id DESC");
        
        $complains = [];
        $data['pc_name'] = DB::select("SELECT DISTINCT id,client_name FROM customer_data");
        foreach($data['pc_name'] as $com) {
            $complains[] = $com->client_name;
        }
        $data['client_nam'] = json_encode($complains);

        return view('client_portal.manage_support_ticket', $data);
    }

    public function change_password(Request $request) {

        $data = [];
        $action = Input::get('submit');

        if($action == "Submit") {

            $this->validate($request, [
                'old_pass'   => 'required',
                'new_pass'   => 'required',
                'repeat_pass'   => 'required'
            ]);

            $old_pass = bcrypt(123456);
            $new_pass = $request->new_pass;
            $repeat_pass = $request->repeat_pass;
            $id = Auth::user()->id;


            if($new_pass !== $repeat_pass) {
                return redirect()->route('change_password')->with("flash_msg", "New password & repeat password did not match");
            }

            $data = User::find($id);
            // dd($data->password);
            if( Hash::check( $request->password, $data->password ) ) {
                dd("Mile nai re vai");
            }
            else {
                dd("ho milse");
            }


        }
        return view('client_portal.change_password', $data);

    }

}
