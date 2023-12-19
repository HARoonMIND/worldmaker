<?php

	use Illuminate\Database\Schema\Blueprint;
	use Illuminate\Database\Migrations\Migration;
	use Illuminate\Support\Facades\Schema;

	class CreateSuggestionTable extends Migration
	{
		/**
		 * Run the migrations.
		 *
		 * @return void
		 */
		public function up()
		{
			$this->down();
			Schema::create('suggestion', function (Blueprint $table) {
				$table->increments('id');
				$table->mediumText('suggestion_key');
				$table->mediumText('suggestion_value');
			});
			DB::table('suggestion')->insert($this->getSuggessionData());
		}

		/**
		 * Reverse the migrations.
		 *
		 * @return void
		 */
		public function down()
		{
			if (Schema::hasTable('suggestion')) {
				Schema::drop('suggestion');
			}
		}

		private function getSuggessionData()
		{
			$suggession = [
				0 =>
					[
						'suggestion_key' => 'acca',
						'suggestion_value' => ' ACCA',
					],
				1 =>
					[
						'suggestion_key' => 'account_training',
						'suggestion_value' => ' Accounting Training ',
					],
				2 =>
					[
						'suggestion_key' => 'others',
						'suggestion_value' => 'Others',
					],
				3 =>
					[
						'suggestion_key' => 'active_directory',
						'suggestion_value' => ' Active Directory ',
					],
				4 =>
					[
						'suggestion_key' => 'advance_product_photography',
						'suggestion_value' => ' Advanced Product Photography ',
					],
				5 =>
					[
						'suggestion_key' => 'business_office_admin',
						'suggestion_value' => ' Business and Office Administration ',
					],
				6 =>
					[
						'suggestion_key' => 'cco',
						'suggestion_value' => ' C.C.O ',
					],
				7 =>
					[
						'suggestion_key' => 'cost_and_mng_acc',
						'suggestion_value' => ' Cost & Mgmt Accounting ',
					],
				8 =>
					[
						'suggestion_key' => 'finance_for_non_finance',
						'suggestion_value' => ' Finance for Non - Financial ',
					],
				9 =>
					[
						'suggestion_key' => 'financial_planning',
						'suggestion_value' => ' Financial Planning ',
					],
				10 =>
					[
						'suggestion_key' => 'iaccm_contract_and_commercial',
						'suggestion_value' => 'IACCM ( contract & commercial mgmt)',
					],
				11 =>
					[
						'suggestion_key' => 'international_accounting_standard_training',
						'suggestion_value' => 'International Accounting Standards Training ',
					],
				12 =>
					[
						'suggestion_key' => 'naviasion_system',
						'suggestion_value' => ' Naviasion System ',
					],
				13 =>
					[
						'suggestion_key' => 'presentation_skills',
						'suggestion_value' => ' Presentation Skills',
					],
				14 =>
					[
						'suggestion_key' => 'prism_certification',
						'suggestion_value' => ' PRISM Certification',
					],
				15 =>
					[
						'suggestion_key' => 'retail_math',
						'suggestion_value' => ' Retail Math ',
					],
				16 =>
					[
						'suggestion_key' => 'sap_certification_program',
						'suggestion_value' => ' SAP certification Program ',
					],
				17 =>
					[
						'suggestion_key' => 'stock_transfer_in_and_out',
						'suggestion_value' => ' Stock Transfer In and Out',
					],
				18 =>
					[
						'suggestion_key' => 'tools_php_mysal',
						'suggestion_value' => ' Tools ( PHP, Mysal)',
					],
				19 =>
					[
						'suggestion_key' => 'video_editing',
						'suggestion_value' => ' Video Editing ',
					],
				20 =>
					[
						'suggestion_key' => 'warehouse_training',
						'suggestion_value' => ' Warehouse Training ',
					],
				21 =>
					[
						'suggestion_key' => 'web_developer',
						'suggestion_value' => ' Web developer ',
					],
				22 =>
					[
						'suggestion_key' => 'windows_server_21016',
						'suggestion_value' => ' Windows Server 2016',
					],
				23 =>
					[
						'suggestion_key' => 'work_rotation_oppurtunity',
						'suggestion_value' => ' Work Rotation Opportunity',
					],
				24 =>
					[
						'suggestion_key' => 'Autocad Course',
						'suggestion_value' => 'autocad_course',
					],
				25 =>
					[
						'suggestion_key' => 'business_communication',
						'suggestion_value' => 'Business Communication ',
					],
				26 =>
					[
						'suggestion_key' => 'cashier_training',
						'suggestion_value' => 'Cashier Training ',
					],
				27 =>
					[
						'suggestion_key' => 'change_management',
						'suggestion_value' => 'Change Management ',
					],
				28 =>
					[
						'suggestion_key' => 'cia',
						'suggestion_value' => 'CIA',
					],
				29 =>
					[
						'suggestion_key' => 'cips',
						'suggestion_value' => 'CIPS (Chartered Institute of Procurement & Supply)',
					],
				30 =>
					[
						'suggestion_key' => 'cma',
						'suggestion_value' => 'CMA (Certified Management Accountant) ',
					],
				31 =>
					[
						'suggestion_key' => 'communication_and_interpersonal_skills',
						'suggestion_value' => 'Communcation and Interpersonal Skills',
					],
				32 =>
					[
						'suggestion_key' => 'cpim',
						'suggestion_value' => 'CPIM (Certified in Production and inventory Management)',
					],
				33 =>
					[
						'suggestion_key' => 'customer_handling_and_sales_technique',
						'suggestion_value' => 'Customer Handling and Sales Technique',
					],
				34 =>
					[
						'suggestion_key' => 'digital_marketing',
						'suggestion_value' => 'Digital Marketing ',
					],
				35 =>
					[
						'suggestion_key' => 'document_control',
						'suggestion_value' => 'Document Control ',
					],
				36 =>
					[
						'suggestion_key' => 'english_language_skills',
						'suggestion_value' => 'English Language Skills ',
					],
				37 =>
					[
						'suggestion_key' => 'erp_advanced_training',
						'suggestion_value' => 'ERP Advanced Training ',
					],
				38 =>
					[
						'suggestion_key' => 'facility_management_course',
						'suggestion_value' => 'Facility Management Course',
					],
				39 =>
					[
						'suggestion_key' => 'financial_analysis',
						'suggestion_value' => 'Financial Analysis ',
					],
				40 =>
					[
						'suggestion_key' => 'fleet_management_system',
						'suggestion_value' => 'Fleet Management System ',
					],
				41 =>
					[
						'suggestion_key' => 'financial_analysis',
						'suggestion_value' => 'Financial Analysis ',
					],
				42 =>
					[
						'suggestion_key' => 'fleet_management_system',
						'suggestion_value' => 'Fleet Management System ',
					],
				43 =>
					[
						'suggestion_key' => 'forward_planning',
						'suggestion_value' => 'Forward Planning ',
					],
				44 =>
					[
						'suggestion_key' => 'general_cleaning_and_hospitality',
						'suggestion_value' => 'General Cleaning and Hospitality',
					],
				45 =>
					[
						'suggestion_key' => 'icai_seminars',
						'suggestion_value' => 'ICAI Seminars',
					],
				46 =>
					[
						'suggestion_key' => 'leadership_training',
						'suggestion_value' => 'Leadership Training ',
					],
				47 =>
					[
						'suggestion_key' => 'lv2_version_mechanic_training',
						'suggestion_value' => 'LV2 version Mechanic training',
					],
				48 =>
					[
						'suggestion_key' => 'msbi',
						'suggestion_value' => 'M.S.B.I ',
					],
				49 =>
					[
						'suggestion_key' => 'magento_training_advance',
						'suggestion_value' => 'Magento Training ( Advanced) ',
					],
				50 =>
					[
						'suggestion_key' => 'motion_graphic',
						'suggestion_value' => 'Motion Graphic ',
					],
				51 =>
					[
						'suggestion_key' => 'ms_office',
						'suggestion_value' => 'MS Office ( Excel / Word / PPT )',
					],
				52 =>
					[
						'suggestion_key' => 'pmp_certification',
						'suggestion_value' => 'PMP Certification ',
					],
				53 =>
					[
						'suggestion_key' => 'problem_solving_and_decision_making',
						'suggestion_value' => 'Problem Solving and Decision Making',
					],
				54 =>
					[
						'suggestion_key' => 'product_training',
						'suggestion_value' => 'Product Training',
					],
				55 =>
					[
						'suggestion_key' => 'retail_pro',
						'suggestion_value' => 'Retail Pro',
					],
				56 =>
					[
						'suggestion_key' => 'social_media_marketing',
						'suggestion_value' => 'Social Media Marketing ',
					],
				57 =>
					[
						'suggestion_key' => 'supply_chain_and_logistics',
						'suggestion_value' => 'Supply Chain & Logistics ',
					],
				58 =>
					[
						'suggestion_key' => 'system_administraion_foundation_1',
						'suggestion_value' => 'System Administration Foundation 1 ',
					],
				59 =>
					[
						'suggestion_key' => 'system_admin_vmware_foundation',
						'suggestion_value' => 'System Administration VMWare Foundation 1 & 2 - Online Training',
					],
				60 =>
					[
						'suggestion_key' => 'system_admin_win_trouble_shoot',
						'suggestion_value' => 'System Administration Windows Trouble Shooting ',
					],
				61 =>
					[
						'suggestion_key' => 'time_and_stress_management',
						'suggestion_value' => 'Time and Stress Management',
					],
				62 =>
					[
						'suggestion_key' => 'vm_standard_training',
						'suggestion_value' => 'VM Standards Training ',
					],
				63 =>
					[
						'suggestion_key' => 'zend_certification_php',
						'suggestion_value' => 'Zend Certification for PHP ',
					]
			];
			return $suggession;
		}
	}
