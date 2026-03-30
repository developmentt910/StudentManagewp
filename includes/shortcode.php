<?php
function sm_student_list_shortcode() {
    // Truy vấn lấy dữ liệu sinh viên
    $args = array(
        'post_type'      => 'student',
        'posts_per_page' => -1, // Lấy tất cả
        'post_status'    => 'publish'
    );
    $query = new WP_Query( $args );

    ob_start(); // Bắt đầu bộ đệm đầu ra

    if ( $query->have_posts() ) {
        ?>
        <div class="sm-student-container">
            <table class="sm-student-table">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>MSSV</th>
                        <th>Họ tên</th>
                        <th>Lớp</th>
                        <th>Ngày sinh</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stt = 1;
                    while ( $query->have_posts() ) {
                        $query->the_post();
                        $post_id = get_the_ID();
                        
                        // Lấy dữ liệu meta
                        $mssv = get_post_meta( $post_id, '_sm_mssv', true );
                        $lop = get_post_meta( $post_id, '_sm_lop', true );
                        $ngay_sinh = get_post_meta( $post_id, '_sm_ngay_sinh', true );
                        
                        // Chuyển định dạng ngày sinh sang dd/mm/yyyy
                        $ngay_sinh_formatted = $ngay_sinh ? date( 'd/m/Y', strtotime( $ngay_sinh ) ) : '';
                        ?>
                        <tr>
                            <td><?php echo $stt++; ?></td>
                            <td><?php echo esc_html( $mssv ); ?></td>
                            <td><?php the_title(); ?></td>
                            <td><?php echo esc_html( $lop ); ?></td>
                            <td><?php echo esc_html( $ngay_sinh_formatted ); ?></td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <?php
        wp_reset_postdata(); // Đặt lại postdata toàn cục của WordPress
    } else {
        echo '<p>Chưa có dữ liệu sinh viên nào trên hệ thống.</p>';
    }

    return ob_get_clean(); // Trả về nội dung đã đệm
}
add_shortcode( 'danh_sach_sinh_vien', 'sm_student_list_shortcode' );