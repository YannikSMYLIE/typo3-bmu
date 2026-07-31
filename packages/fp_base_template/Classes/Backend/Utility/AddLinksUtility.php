<?php

declare(strict_types=1);

namespace Fixpunkt\FpBaseTemplate\Backend\Utility;

use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Domain\RecordInterface;
use TYPO3\CMS\Core\SingletonInterface;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;

class AddLinksUtility implements SingletonInterface
{
    public function __construct(
        protected readonly ConnectionPool $connectionPool
    ) {}

    /**
     * @param array<string, mixed>|RecordInterface $record
     */
    public function add(array|RecordInterface $record): string
    {
        // TYPO3 v14 hands over a RecordInterface, v13 a plain array.
        $record = $record instanceof RecordInterface ? $record->toArray() : $record;

        $html = '';

        // add additional link info
        if ($record['links'] ?? null) {
            $html .= "<hr style='margin: 0.25rem 0;'><strong>Weiterführende Links:</strong><br>" . implode('<br>', $this -> resolveLinks($record['uid']));
        }
        return $html;
    }

    protected function resolveLinks(int $contentElementUid): array
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('tx_fpbasetemplate_domain_model_link');
        $result = $queryBuilder
            ->select('uid', 'button_text', 'link')
            ->from('tx_fpbasetemplate_domain_model_link')
            ->where(
                $queryBuilder->expr()->eq('content_element', $queryBuilder->createNamedParameter($contentElementUid, Connection::PARAM_INT)),
                $queryBuilder->expr()->eq('tablenames', $queryBuilder->createNamedParameter('tt_content', Connection::PARAM_STR)),
            )
            ->executeQuery();

        $links = [];
        $cObj = GeneralUtility::makeInstance(ContentObjectRenderer::class);
        foreach ($result -> fetchAllAssociative() as $row) {
            $links[] = $row['button_text'] . ': ' . $cObj->typoLink_URL(['parameter' => $row['link']]);
        }

        return $links;
    }

}
