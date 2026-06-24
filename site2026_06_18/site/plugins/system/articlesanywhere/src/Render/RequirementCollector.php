<?php
/**
 * @package         Articles Anywhere
 * @version         18.0.2
 * 
 * @author          Peter van Westen <info@regularlabs.com>
 * @link            https://regularlabs.com
 * @copyright       Copyright © 2026 Regular Labs All Rights Reserved
 * @license         GNU General Public License version 2 or later
 */

namespace RegularLabs\Plugin\System\ArticlesAnywhere\Render;

defined('_JEXEC') or die;

use RegularLabs\Plugin\System\ArticlesAnywhere\Debug\Trace;
use RegularLabs\Plugin\System\ArticlesAnywhere\Render\Select\Selection\RequirementBuilder as SelectionRequirementBuilder;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Data\DataTagCollection;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\Foreach\TagCollection as ForeachTagCollection;
use RegularLabs\Plugin\System\ArticlesAnywhere\Tags\If\IfStatementCollection;

class RequirementCollector
{
    public function collectHydrationPlan(
        object                $request,
        DataTagCollection     $data_tags,
        IfStatementCollection $if_statements,
        ForeachTagCollection  $foreach_tags
    ): object
    {
        return Trace::measure('requirements.hydration', function () use (
            $request,
            $data_tags,
            $if_statements,
            $foreach_tags
        ) {
            $data_tag_data_types     = $data_tags->getDataTypes();
            $if_statement_data_types = $if_statements->getDataTypes();

            $data_types = [...$data_tag_data_types, ...$if_statement_data_types];


            Trace::add('requirements.hydration.groups', [
                'tag_type'              => $request->tag_type,
                'data_tag_groups'       => count($data_tag_data_types),
                'if_statement_groups'   => count($if_statement_data_types),
                'hydration_group_count' => count($data_types),
            ]);

            return (object) [
                'data_types'     => $data_types,
                'article_ids'    => [],
                'apply_ordering' => true,
                'apply_limits'   => true,
                'use_local_db'   => false,
            ];
        });
    }

    public function collectSelectionRequirements(
        object                      $request,
        SelectionRequirementBuilder $selection_requirement_builder
    ): array
    {
        return Trace::measure('requirements.selection', function () use ($request, $selection_requirement_builder) {
            $requirements          = [];
            $separate_query_groups = 0;

            foreach ($request->filter_groups as $filters)
            {
                $requirement           = $selection_requirement_builder->build($filters->get() ?? []);
                $requirements[]        = $requirement;
                $separate_query_groups += count($requirement->separate_groups);
            }

            Trace::add('requirements.selection.groups', [
                'tag_type'              => $request->tag_type,
                'filter_group_count'    => count($request->filter_groups),
                'selection_group_count' => count($requirements),
                'separate_query_groups' => $separate_query_groups,
            ]);

            return $requirements;
        });
    }
}
