module.exports = function(grunt) {
    'use strict';

    // Load all grunt tasks
    require('load-grunt-tasks')(grunt);

    grunt.initConfig({
        pkg: grunt.file.readJSON('package.json'),

        // Clean directories
        clean: {
            build: ['admin/css/min', 'admin/js/min', 'public/css/min', 'public/js/min', 'admin/wbcom/assets/css/min', 'admin/wbcom/assets/js/min'],
            rtl: ['admin/css/rtl', 'public/css/rtl', 'admin/wbcom/assets/css/rtl'],
            dist: ['dist/']
        },

        // Copy files for packaging
        copy: {
            dist: {
                files: [
                    {
                        expand: true,
                        src: [
                            '**',
                            '!node_modules/**',
                            '!dist/**',
                            '!.git/**',
                            '!.gitignore',
                            '!.wordpress-org/**',
                            '!package.json',
                            '!package-lock.json',
                            '!gruntfile.js',
                            '!Gruntfile.js',
                            '!docs/**',
                            '!**/*.md',
                            '!**/*.zip'
                        ],
                        dest: 'dist/bp-lock/'
                    }
                ]
            }
        },

        // Create ZIP package
        compress: {
            package: {
                options: {
                    archive: 'dist/bp-lock-<%= pkg.version %>.zip'
                },
                files: [
                    {
                        expand: true,
                        cwd: 'dist/',
                        src: ['bp-lock/**'],
                        dest: '/'
                    }
                ]
            }
        },

        // CSS Minification
        cssmin: {
            admin: {
                files: [{
                    expand: true,
                    cwd: 'admin/css/',
                    src: ['*.css', '!*.min.css'],
                    dest: 'admin/css/min/',
                    ext: '.min.css'
                }]
            },
            public: {
                files: [{
                    expand: true,
                    cwd: 'public/css/',
                    src: ['*.css', '!*.min.css'],
                    dest: 'public/css/min/',
                    ext: '.min.css'
                }]
            },
            wbcom: {
                files: [{
                    expand: true,
                    cwd: 'admin/wbcom/assets/css/',
                    src: ['*.css', '!*.min.css'],
                    dest: 'admin/wbcom/assets/css/min/',
                    ext: '.min.css'
                }]
            }
        },

        // JavaScript Minification
        uglify: {
            options: {
                mangle: true,
                compress: {
                    drop_console: false
                },
                output: {
                    comments: false
                }
            },
            admin: {
                files: [{
                    expand: true,
                    cwd: 'admin/js/',
                    src: ['*.js', '!*.min.js'],
                    dest: 'admin/js/min/',
                    ext: '.min.js'
                }]
            },
            public: {
                files: [{
                    expand: true,
                    cwd: 'public/js/',
                    src: ['*.js', '!*.min.js'],
                    dest: 'public/js/min/',
                    ext: '.min.js'
                }]
            },
            wbcom: {
                files: [{
                    expand: true,
                    cwd: 'admin/wbcom/assets/js/',
                    src: ['*.js', '!*.min.js'],
                    dest: 'admin/wbcom/assets/js/min/',
                    ext: '.min.js'
                }]
            }
        },

        // RTL CSS Generation
        rtlcss: {
            admin: {
                expand: true,
                cwd: 'admin/css/',
                src: ['*.css', '!*.min.css', '!*.rtl.css'],
                dest: 'admin/css/rtl/',
                ext: '.rtl.css'
            },
            public: {
                expand: true,
                cwd: 'public/css/',
                src: ['*.css', '!*.min.css', '!*.rtl.css'],
                dest: 'public/css/rtl/',
                ext: '.rtl.css'
            },
            wbcom: {
                expand: true,
                cwd: 'admin/wbcom/assets/css/',
                src: ['*.css', '!*.min.css', '!*.rtl.css'],
                dest: 'admin/wbcom/assets/css/rtl/',
                ext: '.rtl.css'
            }
        },

        // POT File Generation
        makepot: {
            target: {
                options: {
                    cwd: '',
                    domainPath: '/languages',
                    exclude: ['node_modules/.*', 'vendor/.*'],
                    include: [],
                    mainFile: 'bp-lock.php',
                    potComments: 'Copyright (C) {year} Wbcom Designs\\nThis file is distributed under the same license as the Private Community plugin.',
                    potFilename: 'bp-lock.pot',
                    potHeaders: {
                        'poedit': true,
                        'x-poedit-keywordslist': true,
                        'report-msgid-bugs-to': 'https://wbcomdesigns.com/support/',
                        'last-translator': 'Wbcom Designs <admin@wbcomdesigns.com>',
                        'language-team': 'Wbcom Designs <admin@wbcomdesigns.com>',
                        'x-textdomain-support': 'yes'
                    },
                    processPot: function( pot, options ) {
                        pot.headers['plural-forms'] = 'nplurals=2; plural=(n != 1);';
                        pot.headers['x-poedit-country'] = 'United States';
                        pot.headers['x-poedit-sourcecharset'] = 'UTF-8';
                        pot.headers['x-poedit-basepath'] = '../';
                        pot.headers['x-poedit-searchpath-0'] = '.';
                        pot.headers['x-poedit-bookmarks'] = '';
                        pot.headers['x-generator'] = 'Grunt WP i18n';
                        return pot;
                    },
                    type: 'wp-plugin',
                    updateTimestamp: true,
                    updatePoFiles: false
                }
            }
        },

        // PO/MO File Processing
        po2mo: {
            files: {
                src: 'languages/*.po',
                expand: true
            }
        },

        // Watch for changes
        watch: {
            css: {
                files: ['admin/css/*.css', 'public/css/*.css', 'admin/wbcom/assets/css/*.css', '!**/*.min.css', '!**/*.rtl.css'],
                tasks: ['cssmin', 'rtlcss']
            },
            js: {
                files: ['admin/js/*.js', 'public/js/*.js', 'admin/wbcom/assets/js/*.js', '!**/*.min.js'],
                tasks: ['uglify']
            },
            php: {
                files: ['**/*.php'],
                tasks: ['makepot']
            }
        }
    });

    // Custom task to process PO files to MO
    grunt.registerMultiTask('po2mo', 'Convert PO files to MO files', function() {
        var spawn = require('child_process').spawn;
        var done = this.async();
        var files = grunt.file.expand(this.data.src);
        var remaining = files.length;

        if (remaining === 0) {
            grunt.log.warn('No PO files found.');
            done();
            return;
        }

        files.forEach(function(file) {
            var moFile = file.replace('.po', '.mo');
            var msgfmt = spawn('msgfmt', ['-o', moFile, file]);

            msgfmt.on('close', function(code) {
                if (code === 0) {
                    grunt.log.ok('Generated: ' + moFile);
                } else {
                    grunt.log.error('Failed to generate: ' + moFile);
                }
                remaining--;
                if (remaining === 0) {
                    done();
                }
            });

            msgfmt.on('error', function(err) {
                if (err.code === 'ENOENT') {
                    grunt.log.warn('msgfmt not found. Install gettext tools to generate MO files.');
                } else {
                    grunt.log.error('Error generating MO file: ' + err.message);
                }
                remaining--;
                if (remaining === 0) {
                    done();
                }
            });
        });
    });

    // Register task groups
    grunt.registerTask('minify', ['cssmin', 'uglify']);
    grunt.registerTask('rtl', ['rtlcss']);
    grunt.registerTask('translate', ['makepot', 'po2mo']);
    grunt.registerTask('build', ['clean:build', 'minify', 'clean:rtl', 'rtl']);
    grunt.registerTask('package', ['build', 'translate', 'clean:dist', 'copy:dist', 'compress:package']);
    grunt.registerTask('default', ['build']);

    // Development tasks
    grunt.registerTask('dev', ['build', 'watch']);
    
    // Individual tasks for quick access
    grunt.registerTask('css', ['cssmin']);
    grunt.registerTask('js', ['uglify']);
    grunt.registerTask('pot', ['makepot']);
    grunt.registerTask('mo', ['po2mo']);
};