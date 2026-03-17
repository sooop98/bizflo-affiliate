<?php

if (! function_exists('create_pagination_links')) {
    /**
     * 페이징 링크 생성
     *
     * @param int $totalRows 전체 게시물 수
     * @param int $perPage 한 페이지에 표시할 게시물 수
     * @param int $currentPage 현재 페이지 번호
     * @param string $baseUrl 기본 URL (예: /board?page=)
     * @return string 페이징 링크 HTML
     */
    function create_pagination_links($totalRows, $perPage, $currentPage, $baseUrl)
    {
        $totalPages = ceil($totalRows / $perPage); // 총 페이지 수 계산

        if(!$totalRows) return ''; // 게시물이 없으면 페이징 링크를 생성하지 않음

        $paginationHtml = '<div class="ht-80 bd d-flex align-items-center justify-content-center">';
        $paginationHtml .= '<nav aria-label="Page navigation">';
        $paginationHtml .= '<ul class="pagination pagination-basic mg-b-0">';

        // 첫 페이지 링크
        if ($currentPage > 1) {
            $paginationHtml .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '" data-page="1" aria-label="1"><i class="fa fa-angle-double-left"></i></a></li>';
        }

        // 이전 페이지 링크
        if ($currentPage > 1) {
            $paginationHtml .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . ($currentPage - 1) . '" data-page="' . ($currentPage - 1) . '" aria-label="Prev"><i class="fa fa-angle-left"></i></a></li>';
        }

        // 페이지 번호 범위 계산 (최대 5개)
        $maxLinks = 5;
        $start = max(1, $currentPage - floor($maxLinks / 2));
        $end = $start + $maxLinks - 1;
        if ($end > $totalPages) {
            $end = $totalPages;
            $start = max(1, $end - $maxLinks + 1);
        }

        // 페이지 번호 링크
        for ($i = $start; $i <= $end; $i++) {
            if ($i == $currentPage) {
                $paginationHtml .= '<li class="page-item active"><a class="page-link" href="' . $baseUrl . $i . '" data-page="' . $i . '">' . $i . '</a></li>';
            } else {
                $paginationHtml .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . $i . '" data-page="' . $i . '">' . $i . '</a></li>';
            }
        }

        // // 페이지 번호 링크
        // for ($i = 1; $i <= $totalPages; $i++) {
        //     if ($i == $currentPage) {
        //         $paginationHtml .= '<li class="page-item active"><a class="page-link" href="' . $baseUrl . $i . '" data-page="' . $i . '">' . $i . '</a></li>'; // 현재 페이지
        //     } else {
        //         $paginationHtml .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . $i . '" data-page="' . $i . '">' . $i . '</a></li>';
        //     }
        // }

        // 다음 페이지 링크
        if ($currentPage < $totalPages) {
            $paginationHtml .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . ($currentPage + 1) . '" data-page="' . ($currentPage + 1) . '" aria-label="Next"><i class="fa fa-angle-right"></i></a></li>';
        }

        // 마지막 페이지 링크
        if ($currentPage < $totalPages) {
            $paginationHtml .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . $totalPages . '" data-page="' . $totalPages . '" aria-label="Last"><i class="fa fa-angle-double-right"></i></a></li>';
        }

        $paginationHtml .= '</ul>';
        $paginationHtml .= '</nav>';
        $paginationHtml .= '</div>';

        return $paginationHtml;
    }
}
