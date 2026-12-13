


php artisan fill:hole_locations
# so we can : select * from `holes` where `id` != 2100 order by st_distance(`location`,ST_GeomFromText('POINT(55.660594724305 30.928943497294)')) asc limit 1;
php artisan fill:piece_grow_levels
