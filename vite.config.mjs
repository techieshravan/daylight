import { v4wp } from '@kucrut/vite-for-wp';

export default {
	plugins: [
		v4wp( {
			input: 'src/main.js',
			outDir: 'wp-content/themes/daylight/build',
		} ),
	],
};
