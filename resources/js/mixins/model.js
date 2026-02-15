export default {
    methods: {
        __get(object, attribute, defaultVal) {
            defaultVal = defaultVal || '';
            return object ? _.get(object, attribute) : defaultVal;
        },
        __image(object, attribute, size, defaultVal , isFullURL = false) {
            defaultVal = defaultVal || '';
            if (size)
                return `/image/${size}/${object ? _.get(object, attribute) : defaultVal}`;
            return !isFullURL ? `${object ? _.get(object, attribute) : defaultVal}` : `/image/${object ? _.get(object, attribute) : defaultVal}`;
        },
    }
}