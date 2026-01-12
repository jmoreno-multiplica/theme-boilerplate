const gulp = require("gulp"),
  sass = require("gulp-sass")(require("sass")),
  autoprefixer = require("gulp-autoprefixer"),
  plumber = require("gulp-plumber"),
  sourcemaps = require("gulp-sourcemaps"),
  notify = require("gulp-notify"),
  { exec } = require("child_process");

function swallowError(error) {
  console.log(error.toString());
  this.emit("end");
}

gulp.task("sass", () =>
  gulp
    .src("src/sass/style.scss")
    .pipe(sourcemaps.init())
    .pipe(
      plumber({
        errorHandler: function (err) {
          notify.onError({
            title: "Gulp error in " + err.plugin,
            message: err.toString(),
          })(err);
        },
      })
    )
    .pipe(
      sass({
        outputStyle: "compressed",
      })
    )
    .on("error", swallowError)
    .pipe(
      autoprefixer({
        versions: ["last 2 browsers"],
      })
    )
    .pipe(sourcemaps.write("."))
    .pipe(gulp.dest("./inc/css/"))
    .pipe(
      notify({
        title: "Gulp Task Complete",
        message: "Sass task complete",
      })
    )
);

gulp.task("criticalSass", () =>
  gulp
    .src("src/sass/critical.scss")
    .pipe(sourcemaps.init())
    .pipe(
      plumber({
        errorHandler: function (err) {
          notify.onError({
            title: "Gulp error in " + err.plugin,
            message: err.toString(),
          })(err);
        },
      })
    )
    .pipe(
      sass({
        outputStyle: "compressed",
      })
    )
    .on("error", swallowError)
    .pipe(
      autoprefixer({
        versions: ["last 2 browsers"],
      })
    )
    .pipe(sourcemaps.write("."))
    .pipe(gulp.dest("./inc/css/"))
    .pipe(
      notify({
        title: "Gulp Task Complete",
        message: "Critical Sass task complete",
      })
    )
);

gulp.task("tailwind", (cb) => {
  exec("npm run build:tailwind", (err, stdout, stderr) => {
    console.log(stdout);
    console.log(stderr);
    cb(err);
    notify({
      title: "Gulp Task Complete",
      message: "Tailwind CSS completed",
    }).write("");
  });
});

gulp.task("watch", () => {
  gulp.watch(["**/*.php"], gulp.series("tailwind", "criticalSass"));
  gulp.watch("src/tailwind/input.css", gulp.series("tailwind", "criticalSass"));
  gulp.watch("src/sass/**/**.scss", gulp.series("sass", "criticalSass"));
});

gulp.task("default", gulp.series("tailwind", "watch"));
