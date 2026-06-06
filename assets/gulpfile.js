let gulp = require('gulp'),
	rename = require('gulp-rename'),
	fileinclude = require('gulp-file-include'),
	sass = require('gulp-sass')(require('sass')),
	sourcemaps = require('gulp-sourcemaps'),
	browserSync = require('browser-sync'),
	cleancss = require('gulp-clean-css'),
	autoprefixer = require('gulp-autoprefixer');

gulp.task('browser-sync', function () {
	browserSync({
		server: { baseDir: './' },
		notify: false,
	});
});

function bsReload(done) {
	browserSync.reload();
	done();
}

gulp.task('styles', function () {
	return gulp
		.src('scss/**/*.scss')
		.pipe(sourcemaps.init())
		.pipe(sass({ outputStyle: 'expanded' }))
		.pipe(
			autoprefixer({
				grid: true,
				overrideBrowserslist: ['last 10 versions'],
			})
		)
		.pipe(gulp.dest('css'))
		.pipe(cleancss({ level: { 1: { specialComments: 0 } } }))
		.pipe(sourcemaps.write())
		.pipe(rename('main.min.css'))
		.pipe(gulp.dest('css'))
		.pipe(browserSync.stream());
});

gulp.task('html', function () {
	return gulp
		.src('html-dev/*.html')
		.pipe(
			fileinclude({
				prefix: '@@',
				basepath: '@file',
			})
		)
		.pipe(gulp.dest('./'))
		.pipe(browserSync.reload({ stream: true }));
});

gulp.task('scripts', function () {
	return gulp.src('js/**/*.js').pipe(browserSync.reload({ stream: true }));
});

gulp.task('watch', function () {
	gulp.watch('scss/**/*.scss', gulp.parallel('styles'));
	gulp.watch('js/**/*.js', gulp.parallel('scripts'));
	gulp.watch('html-dev/**/*.html', gulp.parallel('html'));
});

gulp.task('default', gulp.parallel('styles', 'browser-sync', 'watch'));
