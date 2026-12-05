<?php
class ASSIMYSH_Sync
{
    public static function init()
    {
        $batcher = new ASSIMYSH_Batcher();
        $as_engine = new ASSIMYSH_Sync_AS();
        $as_engine->register();

        $orchestrator = new ASSIMYSH_Sync_Orchestrator($batcher, $as_engine);
        $admin = new ASSIMYSH_Sync_Admin($orchestrator);
        $triggers = new ASSIMYSH_Sync_Triggers($orchestrator);

        $admin->register();
        $triggers->register();
       
        add_filter('cron_schedules', [ASSIMYSH_Sync_Scheduler::class, 'register_cron_interval']);
        add_action(ASSIMYSH_Sync_Scheduler::get_single_hook(), [self::class, 'process_queue']);
        add_action(ASSIMYSH_Sync_Scheduler::get_recurring_hook(), [self::class, 'process_queue']);
        ASSIMYSH_Sync_Scheduler::schedule_recurring_queue_runner();
    }

    public static function process_queue(): void
    {
        $batcher = new ASSIMYSH_Batcher();
        $batcher->do_batch();
    }
}
