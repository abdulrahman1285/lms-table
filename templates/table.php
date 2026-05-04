<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<div class="bctlms-wrapper" dir="rtl">

    <?php if ( $atts['show_categories'] === 'yes' && ! empty( $categories ) ) : ?>
    <div class="bctlms-categories-tabs">
        <button class="bctlms-cat-tab bctlms-active" data-cat="all"><?php esc_html_e( 'All', 'barakat-courses-table-tutor-lms' ); ?></button>
        <?php foreach ( $categories as $cat ) : ?>
            <button class="bctlms-cat-tab" data-cat="<?php echo esc_attr( $cat->slug ); ?>">
                <?php echo esc_html( $cat->name ); ?>
            </button>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="bctlms-controls-bar">
        <?php if ( $atts['show_mode_toggle'] === 'yes' ) : ?>
        <div class="bctlms-mode-toggle">
            <button class="bctlms-mode-btn bctlms-mode-active" data-mode="offline"><?php esc_html_e( 'In-person', 'barakat-courses-table-tutor-lms' ); ?></button>
            <button class="bctlms-mode-btn" data-mode="online"><?php esc_html_e( 'Online', 'barakat-courses-table-tutor-lms' ); ?></button>
        </div>
        <?php endif; ?>

        <?php if ( $atts['show_search'] === 'yes' ) : ?>
        <div class="bctlms-search-wrap">
            <span class="bctlms-search-label"><?php esc_html_e( 'Course name', 'barakat-courses-table-tutor-lms' ); ?></span>
            <input type="text" class="bctlms-search" placeholder="<?php esc_attr_e( 'Type here...', 'barakat-courses-table-tutor-lms' ); ?>" />
        </div>
        <?php endif; ?>
    </div>

    <div class="bctlms-table-wrap">
        <table class="bctlms-table">
            <thead>
                <tr>
                    <th><?php esc_html_e( 'Course', 'barakat-courses-table-tutor-lms' ); ?></th>
                    <th><?php esc_html_e( 'Start date', 'barakat-courses-table-tutor-lms' ); ?></th>
                    <th><?php esc_html_e( 'Start time', 'barakat-courses-table-tutor-lms' ); ?></th>
                    <?php if ( $atts['show_price']    === 'yes' ) : ?><th><?php esc_html_e( 'Price', 'barakat-courses-table-tutor-lms' ); ?></th><?php endif; ?>
                    <?php if ( $atts['show_students'] === 'yes' ) : ?><th><?php esc_html_e( 'Students', 'barakat-courses-table-tutor-lms' ); ?></th><?php endif; ?>
                    <?php if ( $atts['show_seats']    === 'yes' ) : ?><th><?php esc_html_e( 'Seats', 'barakat-courses-table-tutor-lms' ); ?></th><?php endif; ?>
                    <?php if ( $atts['show_level']    === 'yes' ) : ?><th><?php esc_html_e( 'Level', 'barakat-courses-table-tutor-lms' ); ?></th><?php endif; ?>
                    <?php if ( $atts['show_duration'] === 'yes' ) : ?><th><?php esc_html_e( 'Duration', 'barakat-courses-table-tutor-lms' ); ?></th><?php endif; ?>
                    <th><?php esc_html_e( 'Details', 'barakat-courses-table-tutor-lms' ); ?></th>
                    <th><?php esc_html_e( 'Register', 'barakat-courses-table-tutor-lms' ); ?></th>
                </tr>
            </thead>
            <tbody id="bctlms-tbody">
            <?php if ( empty( $courses ) ) : ?>
                <tr><td colspan="10" class="bctlms-empty"><?php esc_html_e( 'No courses available at the moment', 'barakat-courses-table-tutor-lms' ); ?></td></tr>
            <?php else : ?>
            <?php foreach ( $courses as $course ) :
                $reg_url = ! empty( $atts['registration_page'] ) ? $atts['registration_page'] : $course['permalink'];
                $is_full = $course['seats_full'];
                $no_seats_label = ! empty( $atts['no_seats_label'] ) ? $atts['no_seats_label'] : __( 'Course is full', 'barakat-courses-table-tutor-lms' );
            ?>
                <tr class="bctlms-row<?php echo $is_full ? ' bctlms-row-full' : ''; ?>"
                    data-title="<?php echo esc_attr( mb_strtolower( $course['title'] ) ); ?>"
                    data-delivery="<?php echo esc_attr( $course['delivery'] ); ?>"
                    data-cats="<?php echo esc_attr( $course['cat_slugs'] ); ?>"
                >
                    <td class="bctlms-course-name">
                        <?php echo esc_html( $course['title'] ); ?>
                        <?php if ( $is_full ) : ?>
                            <span class="bctlms-badge-full"><?php echo esc_html( $no_seats_label ); ?></span>
                        <?php endif; ?>
                    </td>
                    <td class="bctlms-date-cell"><?php echo esc_html( $course['date'] ); ?></td>
                    <td class="bctlms-time-cell"><?php echo esc_html( $course['time'] ) ?: '—'; ?></td>

                    <?php if ( $atts['show_price'] === 'yes' ) : ?>
                    <td class="bctlms-price-cell <?php echo $course['is_free'] ? 'bctlms-free' : ''; ?>">
                        <?php echo $course['is_free'] ? esc_html__( 'Free', 'barakat-courses-table-tutor-lms' ) : esc_html( number_format( (float) $course['price'] ) ) . ' ' . esc_html__( 'EGP', 'barakat-courses-table-tutor-lms' ); ?>
                    </td>
                    <?php endif; ?>

                    <?php if ( $atts['show_students'] === 'yes' ) : ?>
                    <td class="bctlms-meta-cell">👤 <?php echo esc_html( number_format( $course['enrolled'] ) ); ?></td>
                    <?php endif; ?>

                    <?php if ( $atts['show_seats'] === 'yes' ) : ?>
                    <td class="bctlms-meta-cell <?php echo $is_full ? 'bctlms-seats-full' : ''; ?>">
                        <?php
                        if ( $course['seats_left'] < 0 ) {
                            echo '—';
                        } elseif ( $is_full ) {
                            echo '<span class="bctlms-badge-full">' . esc_html( $no_seats_label ) . '</span>';
                        } else {
                            /* translators: %d = number of seats left */
                            echo esc_html( sprintf( _n( '%d seat', '%d seats', $course['seats_left'], 'barakat-courses-table-tutor-lms' ), $course['seats_left'] ) );
                        }
                        ?>
                    </td>
                    <?php endif; ?>

                    <?php if ( $atts['show_level'] === 'yes' ) : ?>
                    <td class="bctlms-meta-cell"><?php echo esc_html( $course['level'] ) ?: '—'; ?></td>
                    <?php endif; ?>

                    <?php if ( $atts['show_duration'] === 'yes' ) : ?>
                    <td class="bctlms-meta-cell"><?php echo esc_html( $course['duration'] ) ?: '—'; ?></td>
                    <?php endif; ?>

                    <td>
                        <a href="<?php echo esc_url( $course['permalink'] ); ?>" class="bctlms-link-detail" target="_blank"><?php esc_html_e( 'View details', 'barakat-courses-table-tutor-lms' ); ?></a>
                    </td>
                    <td>
                        <?php if ( $is_full ) : ?>
                            <span class="bctlms-btn-disabled"><?php echo esc_html( $no_seats_label ); ?></span>
                        <?php else : ?>
                            <a href="<?php echo esc_url( $reg_url ); ?>" class="bctlms-btn-register">&#8635; <?php esc_html_e( 'Send registration request', 'barakat-courses-table-tutor-lms' ); ?></a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="bctlms-pagination" data-per-page="<?php echo intval( $atts['per_page'] ); ?>"></div>
</div>
