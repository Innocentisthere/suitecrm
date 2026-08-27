<?php

class createTaskSourceSite
{
    public const TASK_NAME = 'Я мега крут';
    public const SITE = 'site';

    function createTask(SugarBean $account_bean)
    {
        if ($account_bean->source === self::SITE)
        {
            $newTask = BeanFactory::newBean('Tasks');
            $newTask->name = self::TASK_NAME;
            $newTask->load_relationship('accounts');
            $newTask->accounts->add($account_bean);

            $newTask->save();
        }
        return;
        
    }
}