<?php B_PROLOG_INCLUDED === true || die();

use Bitrix\Main\Error;
use Bitrix\Bizproc\FieldType;
use Bitrix\Main\ErrorCollection;
use Bitrix\Main\Text\HtmlFilter;
use Bitrix\Main\SystemException;
use Bitrix\Main\Localization\Loc;
use Bitrix\Crm\Binding\LeadContactTable;
use Bitrix\Bizproc\Activity\BaseActivity;
use Bitrix\Crm\Binding\ContactCompanyTable;
use Bitrix\Bizproc\Activity\PropertiesDialog;

class CBPCompanyContactsToLeadActivity extends BaseActivity
{
    protected array $entityFields = [];

    protected const FIELD_CODE = 'CONTACTS';

	public function __construct($name)
	{
		parent::__construct($name);

        $this->prepareProperties();
	}

    protected function prepareProperties(): void
    {
        parent::prepareProperties();

        $arPropTypes = [];

        $arPropTypes[self::FIELD_CODE] = ['Type' => FieldType::SELECT];

        $this->SetPropertiesTypes($arPropTypes);
    }

	protected static function getFileName(): string
	{
		return __FILE__;
	}

	protected function internalExecute(): ErrorCollection
	{
		$errors = parent::internalExecute();

        try {
            $leadId = intval(preg_replace('/[^0-9]/', '', $this->GetDocumentId()[2]));

            if (empty($leadId)) {
                throw new SystemException(Loc::getMessage('COMPANY_CONTACTS_ACTIVITY_LEAD_ID_EMPTY'));
            }

            $row = \CCrmLead::GetByID($leadId, false);

            if (empty($row)) {
                throw new SystemException(Loc::getMessage('COMPANY_CONTACTS_ACTIVITY_LEAD_INFO_EMPTY', ['#LEAD_ID#' => $this->leadId]));
            }

            $companyId = $row['COMPANY_ID'];

            if (empty($companyId)) {
                throw new SystemException(Loc::getMessage('COMPANY_CONTACTS_ACTIVITY_COMPANY_ID_EMPTY'));
            }

            $contactIds = ContactCompanyTable::getCompanyContactIDs($companyId);

            if (empty($contactIds)) {
               return $errors;
            }

            $addedContacts = LeadContactTable::query()
                ->addSelect('CONTACT_ID')
                ->where('LEAD_ID', $leadId)
                ->fetchAll();

            $addedContacts = array_column($addedContacts, 'CONTACT_ID');

            $contacts = [];

            foreach ($contactIds as $contactId) {
                if (in_array($contactId, $addedContacts)) {
                    continue;
                }

                $contacts[] = [
                    'LEAD_ID' => $leadId,
                    'CONTACT_ID' => $contactId,
                    'SORT' => 10,
                    'ROLE_ID' => 0,
                    'IS_PRIMARY' => 'N'
                ];
            }

            $addResult = LeadContactTable::addMulti($contacts);

            if (!$addResult->isSuccess()) {
                throw new SystemException(implode($addResult->getErrorMessages()));
            }

        } catch (\Throwable $e) {
            $errors->setError(
                new Error($e->getMessage())
            );
        }

		return $errors;
	}

	public static function getPropertiesDialogMap(?PropertiesDialog $dialog = null): array
	{
		$map = [];
		
		return $map;
	}
}
