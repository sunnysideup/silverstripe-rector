<?php

declare(strict_types=1);

use Netwerkstatt\SilverstripeRector\Rector\BuildTask\BuildTaskDescriptionPropertyRector;
use Netwerkstatt\SilverstripeRector\Rector\BuildTask\BuildTaskIsEnabledPropertyRector;
use Netwerkstatt\SilverstripeRector\Rector\BuildTask\BuildTaskSegmentToCommandNameRector;
use Netwerkstatt\SilverstripeRector\Rector\BuildTask\BuildTaskTitlePropertyRector;
use Netwerkstatt\SilverstripeRector\Rector\BuildTask\EnsureExecuteReturnsCommandSuccessRector;
use Netwerkstatt\SilverstripeRector\Rector\BuildTask\MigrateTaskRunToPolyExecutionRector;
use Netwerkstatt\SilverstripeRector\Rector\BuildTask\BuildTaskToExecuteRector;
use Netwerkstatt\SilverstripeRector\Rector\BuildTask\PolyCommandGetOptionsPublicRector;
use Netwerkstatt\SilverstripeRector\Rector\CMS\MetaTagsHookReturnsStringRector;
use Netwerkstatt\SilverstripeRector\Rector\CMS\RenameCurrentPageIdToCurrentRecordIdRector;
use Netwerkstatt\SilverstripeRector\Rector\CMS\ReplacePageTypeClassesRector;
use Netwerkstatt\SilverstripeRector\Rector\Console\ConvertArrayToInputOptionRector;
use Netwerkstatt\SilverstripeRector\Rector\Console\RemoveVerboseInputOptionRector;
use Netwerkstatt\SilverstripeRector\Rector\Control\AddParentConstructToControllerRector;
use Netwerkstatt\SilverstripeRector\Rector\Control\ReplaceHasCurrWithCurrRector;
use Netwerkstatt\SilverstripeRector\Rector\Control\UpdateControllerRenderSignatureRector;
use Netwerkstatt\SilverstripeRector\Rector\DataObject\DataObjectDebugReturnTypeRector;
use Netwerkstatt\SilverstripeRector\Rector\DataObject\DataObjectValidateReturnTypeRector;
use Netwerkstatt\SilverstripeRector\Rector\DataObject\DataObjectGetByIdToByIDRector;
use Netwerkstatt\SilverstripeRector\Rector\Deprecations\CsvFunctionsEscapeArgumentRector;
use Netwerkstatt\SilverstripeRector\Rector\Deprecations\RemoveVersionedGridFieldStateRector;
use Netwerkstatt\SilverstripeRector\Rector\Deprecations\UserErrorToExceptionRector;
use Netwerkstatt\SilverstripeRector\Rector\Misc\BuildTaskUpdateRector;
use Netwerkstatt\SilverstripeRector\Rector\Misc\RemoveSilverstripeDeprecationCommentRector;
use Netwerkstatt\SilverstripeRector\Rector\Misc\ReplaceUnimportedRemovedClassRector;
use Netwerkstatt\SilverstripeRector\Rector\Forms\FormFieldValidateSignatureRector;
use Netwerkstatt\SilverstripeRector\Rector\Forms\FormFieldValueToGetValueRector;
use Netwerkstatt\SilverstripeRector\Rector\Forms\FormFieldCompositeDatabaseFieldsReturnTypeRector;
use Netwerkstatt\SilverstripeRector\Rector\Injector\FactoryCreateMethodSignatureRector;
use Netwerkstatt\SilverstripeRector\Rector\Misc\ModelDataExistsReturnTypeRector;
use Netwerkstatt\SilverstripeRector\Rector\ORM\ModelDataForTemplateReturnTypeRector;
use Netwerkstatt\SilverstripeRector\Rector\ORM\AddUnionReturnTypeToPrepValueForDBRector;
use Netwerkstatt\SilverstripeRector\Rector\ORM\AddVoidReturnTypeToSaveIntoRector;
use Netwerkstatt\SilverstripeRector\Rector\ORM\DataObjectGetToClassGetRector;
use Netwerkstatt\SilverstripeRector\Rector\ORM\DBCompositeWriteToManipulationSignatureRector;
use Netwerkstatt\SilverstripeRector\Rector\ORM\DBFieldAddToQuerySignatureRector;
use Netwerkstatt\SilverstripeRector\Rector\ORM\DBFieldScaffoldFormFieldSignatureRector;
use Netwerkstatt\SilverstripeRector\Rector\ORM\DBFieldSetValueSignatureRector;
use Netwerkstatt\SilverstripeRector\Rector\ORM\DBVarcharURLReturnTypeRector;
use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\ClassConstFetch\RenameClassConstFetchRector;
use Rector\Renaming\Rector\MethodCall\RenameMethodRector;
use Rector\Renaming\Rector\Name\RenameClassRector;
use Rector\Renaming\Rector\PropertyFetch\RenamePropertyRector;
use Rector\Renaming\ValueObject\MethodCallRename;
use Rector\Renaming\ValueObject\RenameClassAndConstFetch;
use Rector\Renaming\ValueObject\RenameProperty;
use Netwerkstatt\SilverstripeRector\Rector\Misc\BuildTaskUpdateRector\RequestToInputOptionVisitor;
use Netwerkstatt\SilverstripeRector\Rector\Misc\RenameFieldListMethodsWithoutArrayParamRector;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->rule(BuildTaskUpdateRector::class);
    $rectorConfig->ruleWithConfiguration(RenameClassRector::class, [


        'SilverStripe\SecurityReport\Forms\GridFieldExportReportButton' => 'SilverStripe\Reports\SecurityReport\Forms\GridFieldExportReportButton',
        'SilverStripe\SecurityReport\Forms\GridFieldPrintReportButton' => 'SilverStripe\Reports\SecurityReport\Forms\GridFieldPrintReportButton',
        'SilverStripe\SecurityReport\MemberReportExtension' => 'SilverStripe\Reports\SecurityReport\MemberReportExtension',
        'SilverStripe\SecurityReport\UserSecurityReport' => 'SilverStripe\Reports\SecurityReport\UserSecurityReport',
        'SilverStripe\SiteWideContentReport\Form\GridFieldBasicContentReport' => 'SilverStripe\Reports\SiteWideContentReport\Form\GridFieldBasicContentReport',
        'SilverStripe\SiteWideContentReport\Model\SitewideContentTaxonomy' => 'SilverStripe\Reports\SiteWideContentReport\Model\SitewideContentTaxonomy',
        'SilverStripe\SiteWideContentReport\SitewideContentReport' => 'SilverStripe\Reports\SiteWideContentReport\SitewideContentReport',
        'SilverStripe\ExternalLinks\Controllers\CMSExternalLinksController' => 'SilverStripe\Reports\ExternalLinks\Controllers\CMSExternalLinksController',
        'SilverStripe\ExternalLinks\Jobs\CheckExternalLinksJob' => 'SilverStripe\Reports\ExternalLinks\Jobs\CheckExternalLinksJob',
        'SilverStripe\ExternalLinks\Model\BrokenExternalLink' => 'SilverStripe\Reports\ExternalLinks\Model\BrokenExternalLink',
        'SilverStripe\ExternalLinks\Model\BrokenExternalPageTrack' => 'SilverStripe\Reports\ExternalLinks\Model\BrokenExternalPageTrack',
        'SilverStripe\ExternalLinks\Model\BrokenExternalPageTrackStatus' => 'SilverStripe\Reports\ExternalLinks\Model\BrokenExternalPageTrackStatus',
        'SilverStripe\ExternalLinks\BrokenExternalLinksReport' => 'SilverStripe\Reports\ExternalLinks\Reports\BrokenExternalLinksReport',
        'SilverStripe\ExternalLinks\Tasks\CheckExternalLinksTask' => 'SilverStripe\Reports\ExternalLinks\Tasks\CheckExternalLinksTask',
        'SilverStripe\ExternalLinks\Tasks\CurlLinkChecker' => 'SilverStripe\Reports\ExternalLinks\Tasks\CurlLinkChecker',
        'SilverStripe\ExternalLinks\Tasks\LinkChecker' => 'SilverStripe\Reports\ExternalLinks\Tasks\LinkChecker',


        // Validation classes live in SilverStripe\Core\Validation (never in SilverStripe\ORM\Validation)
        'SilverStripe\ORM\Validation\ValidationResult' => 'SilverStripe\Core\Validation\ValidationResult',
        'SilverStripe\ORM\Validation\ValidationException' => 'SilverStripe\Core\Validation\ValidationException',

        // PolyOutput lives in the PolyExecution namespace
        'SilverStripe\Console\PolyOutput' => 'SilverStripe\PolyExecution\PolyOutput',

        //removed extensions
        'SilverStripe\ORM\DataExtension' => 'SilverStripe\Core\Extension',
        'SilverStripe\CMS\Model\SiteTreeExtension' => 'SilverStripe\Core\Extension',
        'SilverStripe\Admin\LeftAndMainExtension' => 'SilverStripe\Core\Extension',

    ]);
    // fixes `extends DataExtension` etc. when the import was swapped/removed but the usage was left behind
    $rectorConfig->ruleWithConfiguration(ReplaceUnimportedRemovedClassRector::class, [
        'SilverStripe\\ORM\\DataExtension' => 'SilverStripe\\Core\\Extension',
        'SilverStripe\\CMS\\Model\\SiteTreeExtension' => 'SilverStripe\\Core\\Extension',
        'SilverStripe\\Admin\\LeftAndMainExtension' => 'SilverStripe\\Core\\Extension',
    ]);
    $rectorConfig->importNames();
    $rectorConfig->removeUnusedImports();
    $rectorConfig->ruleWithConfiguration(RenamePropertyRector::class, [
        new RenameProperty('SilverStripe\Admin\LeftAndMain', 'tree_class', 'model_class'),
        new RenameProperty('SilverStripe\CMS\Model\SiteTree', 'description', 'class_description'),
        new RenameProperty('SilverStripe\CMS\Model\SiteTree', 'icon', 'cms_icon'),
        new RenameProperty('SilverStripe\CMS\Model\SiteTree', 'icon_class', 'cms_icon_class'),
        new RenameProperty('DNADesign\Elemental\Models\BaseElement', 'description', 'class_description'),
    ]);
    $rectorConfig->ruleWithConfiguration(RenameMethodRector::class, [
        new MethodCallRename('SilverStripe\TemplateEngine\ScopeManager', 'obj', 'scopeToIntermediateValue'),
        new MethodCallRename('SilverStripe\ORM\CMSPreviewable', 'CMSEditLink', 'getCMSEditLink'),
        new MethodCallRename('SilverStripe\CMS\Model\CurrentRecordIdentifier', 'currentPageID', 'currentRecordID'),
        new MethodCallRename('SilverStripe\CMS\Model\CurrentRecordIdentifier', 'isCurrentPage', 'isCurrentRecord'),
        new MethodCallRename('SilverStripe\Assets\Storage\DBFile', 'validate', 'validateFilename'),
        new MethodCallRename('SilverStripe\CMS\Controllers\ContentController', 'Menu', 'getMenu'),
        new MethodCallRename('SilverStripe\Model\ModelData', 'cachedCall', 'obj'),
        new MethodCallRename('SilverStripe\SiteConfig\SiteConfigLeftAndMain', 'save_siteconfig', 'save'),
        new MethodCallRename('SilverStripe\Admin\LeftAndMain', 'currentPageID', 'currentRecordID'),
        new MethodCallRename('SilverStripe\Admin\LeftAndMain', 'setCurrentPageID', 'setCurrentRecordID'),
        new MethodCallRename('SilverStripe\Admin\LeftAndMain', 'currentPage', 'currentRecord'),
        new MethodCallRename('SilverStripe\Admin\LeftAndMain', 'isCurrentPage', 'isCurrentRecord'),
        new MethodCallRename('SilverStripe\CMS\Controllers\CMSMain', 'PageList', 'RecordList'),
        new MethodCallRename('SilverStripe\CMS\Controllers\CMSMain', 'LinkPages', 'LinkRecords'),
        new MethodCallRename('SilverStripe\CMS\Controllers\CMSMain', 'LinkPagesWithSearch', 'LinkRecordsWithSearch'),
        new MethodCallRename('SilverStripe\CMS\Controllers\CMSMain', 'LinkPageEdit', 'LinkRecordEdit'),
        new MethodCallRename('SilverStripe\CMS\Controllers\CMSMain', 'LinkPageSettings', 'LinkRecordSettings'),
        new MethodCallRename('SilverStripe\CMS\Controllers\CMSMain', 'LinkPageHistory', 'LinkRecordHistory'),
        new MethodCallRename('SilverStripe\CMS\Controllers\CMSMain', 'LinkPageAdd', 'LinkRecordAdd'),
        new MethodCallRename('SilverStripe\CMS\Controllers\CMSMain', 'SiteTreeAsUL', 'TreeAsUL'),
        new MethodCallRename('SilverStripe\CMS\Controllers\CMSMain', 'getSiteTreeFor', 'getTreeFor'),
        new MethodCallRename('SilverStripe\CMS\Controllers\CMSMain', 'CanOrganiseSitetree', 'canOrganiseTree'),
        new MethodCallRename('SilverStripe\CMS\Controllers\CMSMain', 'getPageTypes', 'getRecordTypes'),
        new MethodCallRename('SilverStripe\CMS\Controllers\CMSMain', 'PageTypes', 'RecordTypes'),
        new MethodCallRename('SilverStripe\CMS\Controllers\CMSMain', 'SiteTreeHints', 'TreeHints'),
        new MethodCallRename('SilverStripe\CMS\Controllers\LeftAndMainRecordIconsExtension', 'generatePageIconsCss',
            'generateRecordIconsCss'),
        new MethodCallRename('SilverStripe\Forms\FormField', 'Value', 'getFormattedValue'),
        new MethodCallRename('SilverStripe\Model\List\ListDecorator', 'TotalItems', 'getTotalItems'),
        new MethodCallRename('SilverStripe\Model\List\PaginatedList', 'TotalItems', 'getTotalItems'),
        new MethodCallRename('SilverStripe\Control\Director', 'get_session_environment_type', 'get_environment_type'),

        // Member hooks
        new MethodCallRename('SilverStripe\Core\Extension', 'afterMemberLoggedIn', 'onAfterMemberLoggedIn'),
        new MethodCallRename('SilverStripe\Core\Extension', 'afterMemberLoggedOut', 'onAfterMemberLoggedOut'),
        new MethodCallRename('SilverStripe\Core\Extension', 'authenticationFailed', 'onAuthenticationFailed'),
        new MethodCallRename(
            'SilverStripe\Core\Extension',
            'authenticationFailedUnknownUser',
            'onAuthenticationFailedUnknownUser'
        ),
        new MethodCallRename('SilverStripe\Core\Extension', 'authenticationSucceeded', 'onAuthenticationSucceeded'),
        new MethodCallRename('SilverStripe\Core\Extension', 'beforeMemberLoggedIn', 'onBeforeMemberLoggedIn'),
        new MethodCallRename('SilverStripe\Core\Extension', 'beforeMemberLoggedOut', 'onBeforeMemberLoggedOut'),
        new MethodCallRename('SilverStripe\Core\Extension', 'registerFailedLogin', 'onRegisterFailedLogin'),
        // LeftAndMain hooks
        new MethodCallRename('SilverStripe\Core\Extension', 'init', 'onInit'),
        // DataObject hooks
        new MethodCallRename('SilverStripe\Core\Extension', 'flushCache', 'onFlushCache'),
        new MethodCallRename('SilverStripe\Core\Extension', 'populateDefaults', 'onAfterPopulateDefaults'),
        new MethodCallRename('SilverStripe\Core\Extension', 'requireDefaultRecords', 'onRequireDefaultRecords'),
        // LostPasswordHandler hooks
        new MethodCallRename('SilverStripe\Core\Extension', 'forgotPassword', 'onForgotPassword'),
        // ErrorPage hooks
        new MethodCallRename('SilverStripe\Core\Extension', 'getDefaultRecords', 'updateDefaultRecords'),
        // SiteTree hooks
        new MethodCallRename('SilverStripe\Core\Extension', 'MetaComponents', 'updateMetaComponents'),
        new MethodCallRename('SilverStripe\Core\Extension', 'MetaTags', 'updateMetaTags'),
        // DataObject validation hook
        new MethodCallRename('SilverStripe\Core\Extension', 'validate', 'updateValidate'),
        // CMSMain hooks
        new MethodCallRename('SilverStripe\Core\Extension', 'updateLinkPageAdd', 'updateLinkRecordAdd'),
        new MethodCallRename('SilverStripe\Core\Extension', 'updateSiteTreeAsUL', 'updateTreeAsUL'),
        new MethodCallRename('SilverStripe\Core\Extension', 'updateSiteTreeHints', 'updateTreeHints'),
        new MethodCallRename('SilverStripe\Core\Extension', 'updateCurrentPageID', 'updateCurrentRecordID'),
        // RememberLoginHash hooks
        new MethodCallRename('SilverStripe\Core\Extension', 'onAfterRenewToken', 'onAfterRenewSession'),
    ]);
    $rectorConfig->rule(ReplaceHasCurrWithCurrRector::class);
    $rectorConfig->rule(DataObjectGetByIdToByIDRector::class);
    $rectorConfig->ruleWithConfiguration(RemoveSilverstripeDeprecationCommentRector::class, [
        'SilverStripe\Model\List\ListDecorator::getTotalItems' => [
            'message' => 'ListDecorator::TotalItems() has been deprecated. Use getTotalItems() instead.',
            'link' => 'https://docs.silverstripe.org/en/5/changelogs/5.4.0/#deprecated-api',
        ],
        'SilverStripe\Model\List\PaginatedList::getTotalItems' => [
            'message' => 'PaginatedList::TotalItems() has been deprecated. Use getTotalItems() instead.',
            'link' => 'https://docs.silverstripe.org/en/5/changelogs/5.4.0/#deprecated-api',
        ],
        'SilverStripe\Forms\FormField::getFormattedValue' => [
            'message' => 'FormField::Value() has been deprecated. It will be replaced by getFormattedValue() and getValue().',
            'link' => 'https://docs.silverstripe.org/en/5/changelogs/5.4.0/#deprecated-api',
        ],
        'SilverStripe\Forms\FormField::validate' => [
            'message' => 'FormField::validate() will take zero arguments and return a ValidationResult object instead of a boolean in CMS 6.0.0.',
            'link' => 'https://docs.silverstripe.org/en/5/changelogs/5.4.0/#deprecated-api',
        ],
        'SilverStripe\Control\Director::get_environment_type' => [
            'message' => 'Director::get_session_environment_type() has been deprecated. Use Director::get_environment_type() instead.',
            'link' => 'https://docs.silverstripe.org/en/5/changelogs/5.4.0/#deprecated-api',
        ],
    ]);
    $rectorConfig->ruleWithConfiguration(RenameClassConstFetchRector::class, [
        new RenameClassAndConstFetch(
            'SilverStripe\Admin\LeftAndMain',
            'SCHEMA_HEADER',
            'SilverStripe\Forms\Schema\FormSchema',
            'SCHEMA_HEADER'
        ),
    ]);
    $rectorConfig->rule(BuildTaskSegmentToCommandNameRector::class);
    $rectorConfig->rule(BuildTaskTitlePropertyRector::class);
    $rectorConfig->rule(EnsureExecuteReturnsCommandSuccessRector::class);
    $rectorConfig->rule(MigrateTaskRunToPolyExecutionRector::class);
    $rectorConfig->rule(BuildTaskToExecuteRector::class);
    $rectorConfig->rule(PolyCommandGetOptionsPublicRector::class);
    $rectorConfig->rule(DataObjectGetToClassGetRector::class);
    $rectorConfig->rule(DataObjectDebugReturnTypeRector::class);
    $rectorConfig->rule(DataObjectValidateReturnTypeRector::class);
    $rectorConfig->rule(FormFieldValidateSignatureRector::class);
    $rectorConfig->rule(FormFieldValueToGetValueRector::class);
    $rectorConfig->rule(FormFieldCompositeDatabaseFieldsReturnTypeRector::class);
    $rectorConfig->rule(MetaTagsHookReturnsStringRector::class);
    $rectorConfig->rule(UserErrorToExceptionRector::class);
    $rectorConfig->rule(CsvFunctionsEscapeArgumentRector::class);
    $rectorConfig->rule(RemoveVerboseInputOptionRector::class);
    $rectorConfig->rule(RenameCurrentPageIdToCurrentRecordIdRector::class);
    $rectorConfig->rule(ReplacePageTypeClassesRector::class);
    $rectorConfig->rule(ConvertArrayToInputOptionRector::class);
    $rectorConfig->rule(AddParentConstructToControllerRector::class);
    $rectorConfig->rule(ModelDataForTemplateReturnTypeRector::class);
    $rectorConfig->rule(AddUnionReturnTypeToPrepValueForDBRector::class);
    $rectorConfig->rule(AddVoidReturnTypeToSaveIntoRector::class);
    $rectorConfig->rule(UpdateControllerRenderSignatureRector::class);
    $rectorConfig->rule(BuildTaskDescriptionPropertyRector::class);
    $rectorConfig->rule(BuildTaskIsEnabledPropertyRector::class);
    $rectorConfig->rule(RemoveVersionedGridFieldStateRector::class);
    $rectorConfig->rule(RenameFieldListMethodsWithoutArrayParamRector::class);
};
