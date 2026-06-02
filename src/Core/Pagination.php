<?php
namespace Core;

class Pagination
{
    private $totalRecords;
    private $perPage;
    private $currentPage;
    private $totalPages;
    private $offset;
    private $queryParams;
    
    /**
     * Constructor
     * 
     * @param int $totalRecords Tổng số bản ghi
     * @param int $perPage Số bản ghi trên mỗi trang
     * @param int $currentPage Trang hiện tại
     * @param array $queryParams Các tham số query khác (search, filter, etc.)
     */
    public function __construct($totalRecords, $perPage = 10, $currentPage = 1, $queryParams = [])
    {
        $this->totalRecords = (int)$totalRecords;
        $this->perPage = (int)$perPage > 0 ? (int)$perPage : 10;
        $this->currentPage = (int)$currentPage > 0 ? (int)$currentPage : 1;
        $this->queryParams = $queryParams;
        
        // Tính tổng số trang
        $this->totalPages = (int)ceil($this->totalRecords / $this->perPage);
        
        // Đảm bảo currentPage không vượt quá totalPages
        if ($this->currentPage > $this->totalPages && $this->totalPages > 0) {
            $this->currentPage = $this->totalPages;
        }
        
        // Tính offset
        $this->offset = ($this->currentPage - 1) * $this->perPage;
    }
    
    /**
     * Lấy offset cho query SQL
     */
    public function getOffset()
    {
        return $this->offset;
    }
    
    /**
     * Lấy limit cho query SQL
     */
    public function getLimit()
    {
        return $this->perPage;
    }
    
    /**
     * Lấy trang hiện tại
     */
    public function getCurrentPage()
    {
        return $this->currentPage;
    }
    
    /**
     * Lấy tổng số trang
     */
    public function getTotalPages()
    {
        return $this->totalPages;
    }
    
    /**
     * Lấy tổng số bản ghi
     */
    public function getTotalRecords()
    {
        return $this->totalRecords;
    }
    
    /**
     * Kiểm tra có trang trước không
     */
    public function hasPrevious()
    {
        return $this->currentPage > 1;
    }
    
    /**
     * Kiểm tra có trang sau không
     */
    public function hasNext()
    {
        return $this->currentPage < $this->totalPages;
    }
    
    /**
     * Lấy số trang trước
     */
    public function getPreviousPage()
    {
        return $this->hasPrevious() ? $this->currentPage - 1 : 1;
    }
    
    /**
     * Lấy số trang sau
     */
    public function getNextPage()
    {
        return $this->hasNext() ? $this->currentPage + 1 : $this->totalPages;
    }
    
    /**
     * Lấy range bản ghi hiện tại (vd: "1-10 of 100")
     */
    public function getRange()
    {
        if ($this->totalRecords == 0) {
            return ['from' => 0, 'to' => 0];
        }
        
        $from = $this->offset + 1;
        $to = min($this->offset + $this->perPage, $this->totalRecords);
        
        return ['from' => $from, 'to' => $to];
    }
    
    /**
     * Lấy danh sách các trang để hiển thị
     * 
     * @param int $adjacents Số trang liền kề hiển thị bên trái/phải
     * @return array
     */
    public function getPages($adjacents = 2)
    {
        $pages = [];
        
        if ($this->totalPages <= 1) {
            return $pages;
        }
        
        // Luôn hiển thị trang đầu
        $pages[] = 1;
        
        // Tính range hiển thị
        $start = max(2, $this->currentPage - $adjacents);
        $end = min($this->totalPages - 1, $this->currentPage + $adjacents);
        
        // Thêm dấu ... nếu cần
        if ($start > 2) {
            $pages[] = '...';
        }
        
        // Thêm các trang ở giữa
        for ($i = $start; $i <= $end; $i++) {
            $pages[] = $i;
        }
        
        // Thêm dấu ... nếu cần
        if ($end < $this->totalPages - 1) {
            $pages[] = '...';
        }
        
        // Luôn hiển thị trang cuối
        if ($this->totalPages > 1) {
            $pages[] = $this->totalPages;
        }
        
        return $pages;
    }
    
    /**
     * Tạo URL cho trang
     * 
     * @param int $page Số trang
     * @return string
     */
    public function getUrl($page)
    {
        $params = $this->queryParams;
        $params['page'] = $page;
        
        return '?' . http_build_query($params);
    }
    
    /**
     * Render HTML pagination
     * 
     * @return string
     */
    public function render()
    {
        if ($this->totalPages <= 1) {
            return '';
        }
        
        $html = '<nav aria-label="Page navigation">';
        $html .= '<ul class="pagination justify-content-center">';
        
        // Previous button
        $html .= '<li class="page-item ' . ($this->hasPrevious() ? '' : 'disabled') . '">';
        $html .= '<a class="page-link" href="' . ($this->hasPrevious() ? $this->getUrl($this->getPreviousPage()) : '#') . '">';
        $html .= '<i class="fas fa-chevron-left"></i> Trước';
        $html .= '</a></li>';
        
        // Page numbers
        foreach ($this->getPages() as $page) {
            if ($page === '...') {
                $html .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
            } else {
                $isActive = $page == $this->currentPage;
                $html .= '<li class="page-item ' . ($isActive ? 'active' : '') . '">';
                $html .= '<a class="page-link" href="' . $this->getUrl($page) . '">' . $page . '</a>';
                $html .= '</li>';
            }
        }
        
        // Next button
        $html .= '<li class="page-item ' . ($this->hasNext() ? '' : 'disabled') . '">';
        $html .= '<a class="page-link" href="' . ($this->hasNext() ? $this->getUrl($this->getNextPage()) : '#') . '">';
        $html .= 'Sau <i class="fas fa-chevron-right"></i>';
        $html .= '</a></li>';
        
        $html .= '</ul></nav>';
        
        return $html;
    }
}
