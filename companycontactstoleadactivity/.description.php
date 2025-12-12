<?php B_PROLOG_INCLUDED === true || die();

use Bitrix\Main\Localization\Loc;
use Bitrix\Bizproc\FieldType;

$arActivityDescription = [
	"NAME" => Loc::getMessage("COMPANY_CONTACTS_ACTIVITY_DESCR_NAME"),
	"DESCRIPTION" => Loc::getMessage("COMPANY_CONTACTS_ACTIVITY_DESC"),
	"TYPE" => "activity",
	"CLASS" => "CompanyContactsToLeadActivity",
	"JSCLASS" => "BizProcActivity",
    'CATEGORY' => [
        'ID' => 'document',
        'OWN_ID' => 'crm',
        'OWN_NAME' => 'CRM',
    ],
	"RETURN" => [
		"COMPANY_ID" => [
			"NAME" => Loc::getMessage("COMPANY_CONTACTS_ACTIVITY_RESULT_ID"),
			"TYPE" => FieldType::INT,
		]
	],
    'FILTER' => [
        'INCLUDE' => [
            ['crm', 'CCrmDocumentLead'],
        ],
    ],
];
