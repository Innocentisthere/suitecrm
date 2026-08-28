<?php

include('bin/cli.php');

class ImportBeansFromXml
{
    public const beanModule = 'Contacts';
    public const xmlObjName = 'contact';

    public static function getMapping () 
    {
        $mapping = [
            'FirstName' => 'first_name',
            'LastName' => 'last_name',
            'Title' => 'title',
            'Email' => 'email1',
            'department' => 'department',
            'Do_not_call' => 'do_not_call',
        ];

        return $mapping;
    }

    public static function processValue (string $key, string $value)
    {
        if ($key === 'Do_not_call') {
            return (int) filter_var($value, FILTER_VALIDATE_BOOL);
        }
        else {
            return (string) $value;
        }
    }
    
    
    public static function processXmlBeanData (array &$data, array $map, SimpleXMLElement | string $xmlBeanData)
    {
        
        if ($xmlBeanData instanceof SimpleXMLElement) {
            foreach ($xmlBeanData->children() as $key => $value)
            {
                if (array_key_exists($key, $map)) {
                    $data[$map[$key]] = self::processValue($key, $value);
                }
                else {
                    self::processXmlBeanData($data, $map, $value);
                }
            }
        }
        else {
            return;
        }
    }

    public static function createBean (array $data)
    {
        $bean = \BeanFactory::getBean(self::beanModule);
        foreach ($data as $field=>$value) 
        {
            $bean->$field = $value;
        } 

        $bean->save();
    }
    
    public static function checkFile (string $filePath)
    {       
        if (empty($filePath)) {
            die('Не указан путь к файлу для парсинга');
        }

        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        if ($extension != 'xml') {
            die('Данный формат не поддерживается');
        };
        
    }

    public static function readXml (string $filePath)
    {
        $xml = simplexml_load_file($filePath);
        if ($xml === false) {
            die('Нарушена структура файла');
        };

        return $xml;
    }

    public static function execute (string $filePath)
    {
        self::checkFile($filePath);
        $xml = self::readXml($filePath);
        $map = self::getMapping();

        $xmlObjName = self::xmlObjName;
        foreach ($xml->$xmlObjName as $xmlBeanData)
        {
            $data = [];
            self::processXmlBeanData($data, $map, $xmlBeanData);
            self::createBean($data);
        };
          

    }
};


$filePath = $argv[1];
ImportBeansFromXml::execute($filePath);