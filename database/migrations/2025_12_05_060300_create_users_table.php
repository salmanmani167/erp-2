<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('users')) {
            return;
        }
        Schema::create('users', function (Blueprint $table) {
            $table->comment('[truncate] except user id 0 & 1');
            $table->integer('id', true);
            $table->text('unique_id')->nullable();
            $table->dateTime('created')->nullable();
            $table->dateTime('updated')->nullable();
            $table->dateTime('deleted')->nullable()->comment('date when acccount was deleted');
            $table->integer('creatorid')->nullable();
            $table->text('email')->nullable()->index('email');
            $table->text('password');
            $table->text('first_name');
            $table->text('last_name');
            $table->text('phone')->nullable();
            $table->text('position')->nullable();
            $table->integer('clientid')->nullable()->index('clientid')->comment('for client users');
            $table->string('account_owner', 10)->nullable()->default('no')->index('primary_contact')->comment('yes | no');
            $table->string('primary_admin', 10)->nullable()->default('no')->comment('yes | no (only 1 primary admin - created during setup)');
            $table->text('avatar_directory')->nullable();
            $table->text('avatar_filename')->nullable();
            $table->text('type')->index('type')->comment('client | team |contact');
            $table->string('status', 20)->nullable()->default('active')->comment('active|suspended|deleted');
            $table->integer('role_id')->default(2)->index('role_id')->comment('for team users');
            $table->dateTime('last_seen')->nullable();
            $table->string('theme', 100)->nullable()->default('default');
            $table->text('last_ip_address')->nullable();
            $table->text('social_facebook')->nullable();
            $table->text('social_twitter')->nullable();
            $table->text('social_linkedin')->nullable();
            $table->text('social_github')->nullable();
            $table->text('social_dribble')->nullable();
            $table->string('pref_language', 200)->nullable()->default('english')->comment('english|french|etc');
            $table->string('pref_email_notifications', 10)->nullable()->default('yes')->comment('yes | no');
            $table->string('pref_leftmenu_position', 50)->nullable()->default('collapsed')->comment('collapsed | open');
            $table->string('pref_statspanel_position', 50)->nullable()->default('collapsed')->comment('collapsed | open');
            $table->string('pref_filter_own_tasks', 50)->nullable()->default('no')->comment('Show only a users tasks in the tasks list');
            $table->string('pref_hide_completed_tasks', 50)->nullable()->default('no')->comment('yes | no');
            $table->string('pref_filter_own_projects', 50)->nullable()->default('no')->comment('Show only a users projects in the projects list');
            $table->string('pref_filter_show_archived_projects', 50)->nullable()->default('no')->comment('Show archived projects');
            $table->string('pref_filter_show_archived_tasks', 50)->nullable()->default('no')->comment('Show archived projects');
            $table->string('pref_filter_show_archived_leads', 50)->nullable()->default('no')->comment('Show archived projects');
            $table->string('pref_filter_show_archived_tickets', 50)->nullable()->default('no')->comment('Show archived tickets');
            $table->string('pref_filter_own_leads', 50)->nullable()->default('no')->comment('Show only a users projects in the leads list');
            $table->string('pref_view_tasks_layout', 50)->nullable()->default('kanban')->comment('list|kanban');
            $table->string('pref_view_leads_layout', 50)->nullable()->default('kanban')->comment('list|kanban');
            $table->string('pref_view_projects_layout', 50)->nullable()->default('list')->comment('list|card|milestone|pipeline|category|gnatt');
            $table->string('pref_theme', 100)->nullable()->default('default');
            $table->string('pref_calendar_dates_projects', 30)->nullable()->default('due')->comment('start|due|start_due');
            $table->string('pref_calendar_dates_tasks', 30)->nullable()->default('due')->comment('start|due|start_due');
            $table->string('pref_calendar_dates_events', 30)->nullable()->default('due')->comment('start|due|start_due');
            $table->string('pref_calendar_view', 30)->nullable()->default('own')->comment('own|all');
            $table->text('remember_token')->nullable();
            $table->string('remember_filters_tickets_status', 20)->nullable()->default('disabled')->comment('enabled|disabled');
            $table->text('remember_filters_tickets_payload')->nullable();
            $table->string('remember_filters_projects_status', 20)->nullable()->default('disabled')->comment('enabled|disabled');
            $table->text('remember_filters_projects_payload')->nullable();
            $table->string('remember_filters_invoices_status', 20)->nullable()->default('disabled')->comment('enabled|disabled');
            $table->text('remember_filters_invoices_payload')->nullable();
            $table->string('remember_filters_estimates_status', 20)->nullable()->default('disabled')->comment('enabled|disabled');
            $table->text('remember_filters_estimates_payload')->nullable();
            $table->string('remember_filters_contracts_status', 20)->nullable()->default('disabled')->comment('enabled|disabled');
            $table->text('remember_filters_contracts_payload')->nullable();
            $table->string('remember_filters_payments_status', 20)->nullable()->default('disabled')->comment('enabled|disabled');
            $table->text('remember_filters_payments_payload')->nullable();
            $table->string('remember_filters_proposals_status', 20)->nullable()->default('disabled')->comment('enabled|disabled');
            $table->text('remember_filters_proposals_payload')->nullable();
            $table->string('remember_filters_clients_status', 20)->nullable()->default('disabled')->comment('enabled|disabled');
            $table->text('remember_filters_clients_payload')->nullable();
            $table->string('remember_filters_leads_status', 20)->nullable()->default('disabled')->comment('enabled|disabled');
            $table->text('remember_filters_leads_payload')->nullable();
            $table->string('remember_filters_tasks_status', 20)->nullable()->default('disabled')->comment('enabled|disabled');
            $table->text('remember_filters_tasks_payload')->nullable();
            $table->string('remember_filters_subscriptions_status', 20)->nullable()->default('disabled')->comment('enabled|disabled');
            $table->text('remember_filters_subscriptions_payload')->nullable();
            $table->string('remember_filters_products_status', 20)->nullable()->default('disabled')->comment('enabled|disabled');
            $table->text('remember_filters_products_payload')->nullable();
            $table->string('remember_filters_expenses_status', 20)->nullable()->default('disabled')->comment('enabled|disabled');
            $table->text('remember_filters_expenses_payload')->nullable();
            $table->string('remember_filters_timesheets_status', 20)->nullable()->default('disabled')->comment('enabled|disabled');
            $table->text('remember_filters_timesheets_payload')->nullable();
            $table->text('forgot_password_token')->nullable()->comment('random token');
            $table->dateTime('forgot_password_token_expiry')->nullable();
            $table->string('force_password_change', 10)->nullable()->default('no')->comment('yes|no');
            $table->string('notifications_system', 30)->nullable()->default('no')->comment('no| yes | yes_email [everyone] NB: database defaults for all notifications are \'no\' actual values must be set in the settings config file');
            $table->string('notifications_new_project', 30)->nullable()->default('no')->comment('no| yes_email [client]');
            $table->string('notifications_projects_activity', 30)->nullable()->default('no')->comment('no | yes | yes_email |[everyone]');
            $table->string('notifications_projects_comments', 30)->nullable()->default('yes_email')->comment('no | yes | yes_mentions | yes_email | yes_email_mentions | [everyone]');
            $table->string('notifications_billing_activity', 30)->nullable()->default('no')->comment('no | yes | yes_email |[team]');
            $table->string('notifications_new_assignement', 30)->nullable()->default('no')->comment('no | yes | yes_email [team]');
            $table->string('notifications_leads_activity', 30)->nullable()->default('no')->comment('no | yes | yes_email [team]');
            $table->string('notifications_leads_comments', 30)->nullable()->default('yes_email')->comment('no | yes | yes_mentions | yes_email | yes_email_mentions | [everyone]');
            $table->string('notifications_tasks_activity', 30)->nullable()->default('no')->comment('no | yes | yes_email |[everyone]');
            $table->string('notifications_tasks_comments', 30)->nullable()->default('yes_email')->comment('no | yes | yes_mentions | yes_email | yes_email_mentions | [everyone]');
            $table->string('notifications_tickets_activity', 30)->nullable()->default('no')->comment('no | yes | yes_email  [everyone]');
            $table->string('notifications_reminders', 30)->nullable()->default('yes_email')->comment('yes_email | no');
            $table->string('dashboard_access', 150)->nullable()->default('yes')->index('dashboard_access')->comment('yes|no');
            $table->string('welcome_email_sent', 150)->nullable()->default('no')->comment('yes|no');
            $table->text('space_uniqueid')->nullable();
            $table->text('timezone')->nullable()->comment('experimental');
            $table->text('gateways_stripe_customer_id')->nullable()->comment('optional - when customer pays via ');
            $table->text('gateways_paypal_customer_id')->nullable()->comment('global gateway');
            $table->text('gateways_square_customer_id')->nullable()->comment('global gateway');
            $table->text('gateways_braintree_customer_id')->nullable()->comment('global gateway');
            $table->text('gateways_authorize_net_customer_id')->nullable()->comment('global gateway');
            $table->text('gateways_adyen_customer_id')->nullable()->comment('global gateway');
            $table->text('gateways_worldpay_customer_id')->nullable()->comment('global gateway');
            $table->text('gateways_checkout_com_customer_id')->nullable()->comment('global gateway');
            $table->text('gateways_2checkout_customer_id')->nullable()->comment('global gateway');
            $table->text('gateways_lemonsqueezy_customer_id')->nullable()->comment('global gateway');
            $table->text('gateways_paddle_customer_id')->nullable()->comment('global gateway');
            $table->text('gateways_gumroad_customer_id')->nullable()->comment('global gateway');
            $table->text('gateways_fastspring_customer_id')->nullable()->comment('global gateway');
            $table->text('gateways_razorpay_customer_id')->nullable()->comment('indian gateway');
            $table->text('gateways_paytm_customer_id')->nullable()->comment('indian gateway');
            $table->text('gateways_phonepe_customer_id')->nullable()->comment('indian gateway');
            $table->text('gateways_ccavenue_customer_id')->nullable()->comment('indian gateway');
            $table->text('gateways_billdesk_customer_id')->nullable()->comment('indian gateway');
            $table->text('gateways_cashfree_customer_id')->nullable()->comment('indian gateway');
            $table->text('gateways_flutterwave_customer_id')->nullable()->comment('african gateway');
            $table->text('gateways_paystack_customer_id')->nullable()->comment('african gateway');
            $table->text('gateways_pesapal_customer_id')->nullable()->comment('african gateway');
            $table->text('gateways_dpo_customer_id')->nullable()->comment('african gateway');
            $table->text('gateways_payfast_customer_id')->nullable()->comment('african gateway');
            $table->text('gateways_mercadopago_customer_id')->nullable()->comment('brazil gateway');
            $table->text('gateways_pagseguro_customer_id')->nullable()->comment('brazil gateway');
            $table->text('gateways_stone_customer_id')->nullable()->comment('brazil gateway');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
