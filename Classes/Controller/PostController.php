<?php
declare(strict_types = 1);

namespace T3starter\T3starterBlogTheme\Controller;

use Psr\Http\Message\ResponseInterface;
use T3G\AgencyPack\Blog\Controller\PostController as BlogPostController;
use T3G\AgencyPack\Blog\Pagination\BlogPagination;
use TYPO3\CMS\Core\Pagination\ArrayPaginator;

class PostController extends BlogPostController
{
    public function listByDemandAction(int $currentPage = 1): ResponseInterface
    {
        $repositoryDemand = $this->postRepositoryDemandFactory->createFromSettings($this->settings['demand'] ?? []);
        $posts = $this->postRepository->findByRepositoryDemand($repositoryDemand);

        if ($this->request->getFormat() !== 'rss') {
            $maximumNumberOfLinks = (int) ($this->settings['lists']['pagination']['maximumNumberOfLinks'] ?? 0);
            $itemsPerPage = max(1, (int) ($this->settings['lists']['pagination']['itemsPerPage'] ?? 10));
            $paginator = new ArrayPaginator($posts, max(1, $currentPage), $itemsPerPage);
            $pagination = new BlogPagination($paginator, $maximumNumberOfLinks);
        }

        $this->view->assign('type', 'demand');
        $this->view->assign('demand', $repositoryDemand);
        $this->view->assign('posts', $posts);
        $this->view->assign('pagination', $pagination ?? null);

        return $this->htmlResponse();
    }
}