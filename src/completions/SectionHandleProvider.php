<?php

declare(strict_types=1);

namespace stimmt\craft\Mcp\completions;

use Craft;
use craft\models\Section;
use craft\services\Sections;

/**
 * Provides completion values for section handles.
 *
 * @author Max van Essen <support@stimmt.digital>
 */
final class SectionHandleProvider extends CraftCompletionProvider {
    /**
     * @return string[]
     */
    protected function fetchValues(): array {
        /** @var Sections $sectionsService */
        $sectionsService = Craft::$app->getSections();

        /** @var Section[] $sections */
        $sections = $sectionsService->getAllSections();

        return array_values(array_map(
            fn (Section $section): string => $section->handle ?? '',
            $sections,
        ));
    }
}
