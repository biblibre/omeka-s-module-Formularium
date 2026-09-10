MODULE := $(notdir $(CURDIR))
VERSION := $(shell php -r 'echo parse_ini_file("config/module.ini")["version"];')
TAG := v${VERSION}
ZIP := ${MODULE}-${VERSION}.zip

dist: ${ZIP}

${ZIP}:
	git archive -o $@ --prefix=${MODULE}/ ${TAG}
	@if git cat-file -e ${TAG}:composer.json 2>/dev/null; then \
		echo "Adding composer dependencies to $@" \
		&& tmpdir=$$(mktemp -d) zipfile=$$(realpath "$@") \
		&& git worktree add -q --detach "$${tmpdir}/${MODULE}" ${TAG} \
		&& composer install -q -d "$${tmpdir}/${MODULE}" --no-dev \
		&& cd "$${tmpdir}" \
		&& zip -q -r "$$zipfile" "${MODULE}/vendor" \
		&& cd "${CURDIR}" \
		&& git worktree remove "$${tmpdir}/${MODULE}" \
		&& rmdir "$$tmpdir"; \
	fi

.PHONY: ${ZIP}
