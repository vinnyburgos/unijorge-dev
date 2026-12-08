# unijorge Theme

1 - Init Local Wordpress development:

Create project using local or laragon.

2 - Clone project to folder theme:
```bash
git clone https://gitlab.com/people-interactive/unijorge/theme.git unijorge-theme
```

3 - Enter in Wordpress Admin:

  - 1 - http://url-projet/wp-admin
  - 2 - Aparência
  - 3 - Tema
  - 4 - Select unijorge

4 - Install dependencie
```
npm install
```
Or:
```
yarn
```

5 - Change proxy in ```gulpfile.babel.js```:
```js
export const serve = done => {
  server.init({
    proxy: "http://unijorge.test" // put your local website link here
  });
  done();
};
```

6 - Start enviroment dev:
```bash
npm run dev
```
Or:
```bash
yarn dev
```
