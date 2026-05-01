<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Customerdata;
use App\Microsoft;
use App\Barracuda;
use App\Vps;
use Auth;

class MicrosoftController extends Controller
{
	public function index(){
		$data = DB::table('customer_data')->where('service_name', '=', 'microsoft')->get();
		return view('customer.manage_microsoft')->with('data',$data);
	}
	public function index_barracuda(){
		$data = DB::table('customer_data')->where('service_name', '=', 'barracuda')->get();
		return view('customer.manage_barracuda')->with('data',$data);
	}
	public function index_vps(){
		$data = DB::table('customer_data')->where('service_name', '=', 'vps')->get();
		return view('customer.manage_vps')->with('data',$data);
	}
	public function store(Request $request){
		$service = "microsoft";

		$microsoft = new Customerdata;

		$microsoft->service_name = $service;
		$microsoft->date = $request->mic_date;
		$microsoft->advice_no = $request->mic_adviceno;
		$microsoft->client_name = $request->mic_clientname;
		$microsoft->area_code = $request->mic_areacode;
		$microsoft->service_type = $request->mic_servicetype;
		$microsoft->link_type = $request->mic_linktype;
		$microsoft->ert = $request->mic_ert;
		$microsoft->sub_client = $request->mic_subclient;
		$microsoft->branch = $request->mic_branch;
		$microsoft->address = $request->mic_address;
		$microsoft->imp_supervisor = $request->mic_implsup;
		$microsoft->design_supervisor = $request->mic_dessup;
		$microsoft->assign = $request->mic_assign;
		$microsoft->contact_person_1 = $request->mic_contactperson1;
		$microsoft->contact_person_2 = $request->mic_contactperson2;
		$microsoft->contact_person_3 = $request->mic_contactperson3;
		$microsoft->contact_person_4 = $request->mic_contactperson4;
		$microsoft->contact_person_5 = $request->mic_contactperson5;
		$microsoft->contact_person_6 = $request->mic_contactperson6;
		$microsoft->phone_1 = $request->mic_phone1;
		$microsoft->phone_2 = $request->mic_phone2;
		$microsoft->phone_3 = $request->mic_phone3;
		$microsoft->phone_4 = $request->mic_phone4;
		$microsoft->phone_5 = $request->mic_phone5;
		$microsoft->phone_6 = $request->mic_phone6;
		$microsoft->email_1 = $request->mic_email1;
		$microsoft->email_2 = $request->mic_email2;
		$microsoft->email_3 = $request->mic_email3;
		$microsoft->email_4 = $request->mic_email4;
		$microsoft->email_5 = $request->mic_email5;
		$microsoft->email_6 = $request->mic_email6;
		$microsoft->created_by = Auth::user()->name;
		$microsoft->save();

		$id = $microsoft->id;

		$microsoft_info = new Microsoft;

		$microsoft_info->activedirectory = $request->mic_activedirectory;
		$microsoft_info->adreplication = $request->mic_adreplication;
		$microsoft_info->clientdomainname = $request->mic_clientdomainname;
		$microsoft_info->emailaddress = $request->mic_email;
		$microsoft_info->msservices = $request->mic_msservices;
		$microsoft_info->servicesversion = $request->mic_serviceversion;
		$microsoft_info->cus_id = $id;
		$microsoft_info->created_by = Auth::user()->name;
		$microsoft_info->save();

		$data = "Client added successfully";
        echo $data;
        exit;

	}

	public function store_barracuda(Request $request){

		$service_name = "barracuda";

		$barracuda = new Customerdata;

		$barracuda->service_name = $service_name;
		$barracuda->date = $request->bar_date;
		$barracuda->advice_no = $request->bar_adviceno;
		$barracuda->client_name = $request->bar_clientname;
		$barracuda->area_code = $request->bar_areacode;
		$barracuda->service_type = $request->bar_servicetype;
		$barracuda->link_type = $request->bar_linktype;
		$barracuda->ert = $request->bar_ert;
		$barracuda->sub_client = $request->bar_subclient;
		$barracuda->branch = $request->bar_branch;
		$barracuda->address = $request->bar_address;
		$barracuda->imp_supervisor = $request->bar_implsup;
		$barracuda->design_supervisor = $request->bar_dessup;
		$barracuda->assign = $request->bar_assign;
		$barracuda->contact_person_1 = $request->bar_contactperson1;
		$barracuda->contact_person_2 = $request->bar_contactperson2;
		$barracuda->contact_person_3 = $request->bar_contactperson3;
		$barracuda->contact_person_4 = $request->bar_contactperson4;
		$barracuda->contact_person_5 = $request->bar_contactperson5;
		$barracuda->contact_person_6 = $request->bar_contactperson6;
		$barracuda->phone_1 = $request->bar_phone1;
		$barracuda->phone_2 = $request->bar_phone2;
		$barracuda->phone_3 = $request->bar_phone3;
		$barracuda->phone_4 = $request->bar_phone4;
		$barracuda->phone_5 = $request->bar_phone5;
		$barracuda->phone_6 = $request->bar_phone6;
		$barracuda->email_1 = $request->bar_email1;
		$barracuda->email_2 = $request->bar_email2;
		$barracuda->email_3 = $request->bar_email3;
		$barracuda->email_4 = $request->bar_email4;
		$barracuda->email_5 = $request->bar_email5;
		$barracuda->email_6 = $request->bar_email6;
		$barracuda->created_by = Auth::user()->name;
		$barracuda->save();

		$id = $barracuda->id;

		$barracuda_info = new Barracuda;

		$barracuda_info->inbound = $request->bar_inbound;
		$barracuda_info->outbound = $request->bar_outbound;
		$barracuda_info->domainname = $request->bar_domainname;
		$barracuda_info->mailserveraddress = $request->bar_mailserver;
		$barracuda_info->mailserverversion = $request->bar_mailserverversion;
		$barracuda_info->service = $request->bar_service;
		$barracuda_info->totaluser = $request->bar_totlauser;
		$barracuda_info->cus_id = $id;
		$barracuda_info->created_by = Auth::user()->name;
		$barracuda_info->save();

		$data = "Client added successfully";
        echo $data;
        exit;

	}  

	public function store_vps(Request $request){

		$service_name_vps = "vps";

		$vps = new Customerdata;

		$vps->service_name = $service_name_vps;
		$vps->date = $request->vps_date;
		$vps->advice_no = $request->vps_adviceno;
		$vps->client_name = $request->vps_clientname;
		$vps->area_code = $request->vps_areacode;
		$vps->service_type = $request->vps_servicetype;
		$vps->link_type = $request->vps_linktype;
		$vps->ert = $request->vps_ert;
		$vps->sub_client = $request->vps_subclient;
		$vps->branch = $request->vps_branch;
		$vps->address = $request->vps_address;
		$vps->imp_supervisor = $request->vps_implsup;
		$vps->design_supervisor = $request->vps_dessup;
		$vps->assign = $request->vps_assign;
		$vps->contact_person_1 = $request->vps_contactperson1;
		$vps->contact_person_2 = $request->vps_contactperson2;
		$vps->contact_person_3 = $request->vps_contactperson3;
		$vps->contact_person_4 = $request->vps_contactperson4;
		$vps->contact_person_5 = $request->vps_contactperson5;
		$vps->contact_person_6 = $request->vps_contactperson6;
		$vps->phone_1 = $request->vps_phone1;
		$vps->phone_2 = $request->vps_phone2;
		$vps->phone_3 = $request->vps_phone3;
		$vps->phone_4 = $request->vps_phone4;
		$vps->phone_5 = $request->vps_phone5;
		$vps->phone_6 = $request->vps_phone6;
		$vps->email_1 = $request->vps_email1;
		$vps->email_2 = $request->vps_email2;
		$vps->email_3 = $request->vps_email3;
		$vps->email_4 = $request->vps_email4;
		$vps->email_5 = $request->vps_email5;
		$vps->email_6 = $request->vps_email6;
		$vps->created_by = Auth::user()->name;
		$vps->save();

		$id_vps = $vps->id;

		$vps_info = new Vps;

		$vps_info->ostype = $request->vps_ostype;
		$vps_info->osversion = $request->vps_osversion;
		$vps_info->typeofservice = $request->vps_type;
		$vps_info->core = $request->vps_core;
		$vps_info->memory = $request->vps_memory;
		$vps_info->space = $request->vps_space;
		$vps_info->bandwith = $request->vps_bandwith;
		$vps_info->remoteccessip = $request->vps_remoteaccess;
		$vps_info->cus_id = $id_vps;
		$vps_info->created_by = Auth::user()->name;
		$vps_info->save();

		$data = "Client added successfully";
        echo $data;
        exit;


	} 
}
