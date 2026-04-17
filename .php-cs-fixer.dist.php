<?php declare(strict_types=1);

/*
 * Copyright (c) Digital Claim Solutions B.V.- All rights reserved
 * Unauthorized copying of this file, via any medium is strictly prohibited
 * Proprietary and confidential
 */

use PhpCsFixer\Config;
use PhpCsFixer\Finder;
use PhpCsFixerCustomFixers\Fixer\CommentSurroundedBySpacesFixer;
use PhpCsFixerCustomFixers\Fixer\ConstructorEmptyBracesFixer;
use PhpCsFixerCustomFixers\Fixer\DeclareAfterOpeningTagFixer;
use PhpCsFixerCustomFixers\Fixer\EmptyFunctionBodyFixer;
use PhpCsFixerCustomFixers\Fixer\IssetToArrayKeyExistsFixer;
use PhpCsFixerCustomFixers\Fixer\MultilineCommentOpeningClosingAloneFixer;
use PhpCsFixerCustomFixers\Fixer\MultilinePromotedPropertiesFixer;
use PhpCsFixerCustomFixers\Fixer\NoDuplicatedArrayKeyFixer;
use PhpCsFixerCustomFixers\Fixer\NoDuplicatedImportsFixer;
use PhpCsFixerCustomFixers\Fixer\NoImportFromGlobalNamespaceFixer;
use PhpCsFixerCustomFixers\Fixer\NoLeadingSlashInGlobalNamespaceFixer;
use PhpCsFixerCustomFixers\Fixer\NoNullableBooleanTypeFixer;
use PhpCsFixerCustomFixers\Fixer\NoSuperfluousConcatenationFixer;
use PhpCsFixerCustomFixers\Fixer\NoTrailingCommaInSinglelineFixer;
use PhpCsFixerCustomFixers\Fixer\NoUselessCommentFixer;
use PhpCsFixerCustomFixers\Fixer\NoUselessDirnameCallFixer;
use PhpCsFixerCustomFixers\Fixer\NoUselessDoctrineRepositoryCommentFixer;
use PhpCsFixerCustomFixers\Fixer\NoUselessParenthesisFixer;
use PhpCsFixerCustomFixers\Fixer\NoUselessStrlenFixer;
use PhpCsFixerCustomFixers\Fixer\PhpdocNoIncorrectVarAnnotationFixer;
use PhpCsFixerCustomFixers\Fixer\PhpdocSingleLineVarFixer;
use PhpCsFixerCustomFixers\Fixer\PhpUnitAssertArgumentsOrderFixer;
use PhpCsFixerCustomFixers\Fixer\PhpUnitDedicatedAssertFixer;
use PhpCsFixerCustomFixers\Fixer\PhpUnitNoUselessReturnFixer;
use PhpCsFixerCustomFixers\Fixer\PromotedConstructorPropertyFixer;
use PhpCsFixerCustomFixers\Fixer\ReadonlyPromotedPropertiesFixer;
use PhpCsFixerCustomFixers\Fixer\SingleSpaceAfterStatementFixer;
use PhpCsFixerCustomFixers\Fixer\SingleSpaceBeforeStatementFixer;
use PhpCsFixerCustomFixers\Fixer\StringableInterfaceFixer;
use PhpCsFixerCustomFixers\Fixers;

if (!file_exists(__DIR__.'/src')) {
    exit(0);
}

$header = <<<'EOF'
    Copyright (c) Digital Claim Solutions B.V.- All rights reserved
    Unauthorized copying of this file, via any medium is strictly prohibited
    Proprietary and confidential
    EOF;

$finder = Finder::create()
    ->ignoreDotFiles(false)
    ->ignoreVCSIgnored(true)
    ->in(__DIR__)
;

$config = new Config();
$config
    ->registerCustomFixers(new Fixers())
    ->setRiskyAllowed(true)
    ->setRules([
        '@PHP84Migration' => true,
        '@PHPUnit75Migration:risky' => true,
        '@PHPUnit100Migration:risky' => true,
        '@Symfony' => true,
        '@Symfony:risky' => true,
        '@PhpCsFixer' => true,
        '@PhpCsFixer:risky' => true,
        'yoda_style' => [
            'equal' => false,
            'identical' => false,
            'less_and_greater' => false,
        ],
        'protected_to_private' => false,
        'new_expression_parentheses' => false, // Remove this whenever composer.json has requirement: "php": ">=8.4"
        'php_unit_test_class_requires_covers' => false,
        'php_unit_internal_class' => false,
        'native_constant_invocation' => [
            'strict' => false,
        ],
        'nullable_type_declaration_for_default_null_value' => true,
        'general_phpdoc_annotation_remove' => [
            'annotations' => [
                'expectedDeprecation',
            ],
        ],
        'no_superfluous_phpdoc_tags' => true,
        'header_comment' => [
            'header' => $header,
        ],
        'modernize_strpos' => true,
        'get_class_to_class_keyword' => true,
        'phpdoc_align' => [
            'align' => 'left',
        ],
        'php_unit_test_case_static_method_calls' => [
            'call_type' => 'this',
        ],
        'declare_strict_types' => true,
        CommentSurroundedBySpacesFixer::name() => true,
        ConstructorEmptyBracesFixer::name() => true,
        DeclareAfterOpeningTagFixer::name() => true,
        EmptyFunctionBodyFixer::name() => true,
        IssetToArrayKeyExistsFixer::name() => true,
        MultilineCommentOpeningClosingAloneFixer::name() => true,
        MultilinePromotedPropertiesFixer::name() => true,
        NoDuplicatedArrayKeyFixer::name() => true,
        NoDuplicatedImportsFixer::name() => true,
        NoImportFromGlobalNamespaceFixer::name() => true,
        NoLeadingSlashInGlobalNamespaceFixer::name() => true,
        NoNullableBooleanTypeFixer::name() => false,
        NoSuperfluousConcatenationFixer::name() => true,
        NoTrailingCommaInSinglelineFixer::name() => true,
        NoUselessCommentFixer::name() => true,
        NoUselessDirnameCallFixer::name() => true,
        NoUselessDoctrineRepositoryCommentFixer::name() => true,
        NoUselessStrlenFixer::name() => true,
        NoUselessParenthesisFixer::name() => true,
        PhpUnitAssertArgumentsOrderFixer::name() => true,
        PhpUnitDedicatedAssertFixer::name() => true,
        PhpUnitNoUselessReturnFixer::name() => true,
        PhpdocSingleLineVarFixer::name() => true,
        PhpdocNoIncorrectVarAnnotationFixer::name() => false,
        PromotedConstructorPropertyFixer::name() => true,
        ReadonlyPromotedPropertiesFixer::name() => true,
        SingleSpaceAfterStatementFixer::name() => true,
        SingleSpaceBeforeStatementFixer::name() => true,
        StringableInterfaceFixer::name() => true,
    ])
    ->setFinder($finder)
;

return $config;
