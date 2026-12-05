<?php
class ASSISTMYSHOP_Sync
{
    public static function init()
    {
        $batcher = new ASSISTMYSHOP_Batcher();
        $as_engine = new ASSISTMYSHOP_Sync_AS();
        $as_engine->register();

        $orchestrator = new ASSISTMYSHOP_Sync_Orchestrator($batcher, $as_engine);
        $admin = new ASSISTMYSHOP_Sync_Admin($orchestrator);
        $triggers = new ASSISTMYSHOP_Sync_Triggers($orchestrator);

        $admin->register();
        $triggers->register();
       
        add_filter('cron_schedules', [ASSISTMYSHOP_Sync_Scheduler::class, 'register_cron_interval']);
        add_action(ASSISTMYSHOP_Sync_Scheduler::get_single_hook(), [self::class, 'process_queue']);
        add_action(ASSISTMYSHOP_Sync_Scheduler::get_recurring_hook(), [self::class, 'process_queue']);
        ASSISTMYSHOP_Sync_Scheduler::schedule_recurring_queue_runner();
    }

    public static function process_queue(): void
    {
        $batcher = new ASSISTMYSHOP_Batcher();
        $batcher->do_batch();
    }
}
