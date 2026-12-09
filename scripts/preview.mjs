import { spawn } from 'node:child_process'
import { createReadStream, existsSync, statSync } from 'node:fs'
import { createServer } from 'node:http'
import { extname, join, normalize, sep } from 'node:path'
import { fileURLToPath } from 'node:url'

const rootDir = fileURLToPath(new URL('..', import.meta.url))
const publicDir = join(rootDir, '.output', 'public')
const port = Number(process.env.PORT) || 3000

const types = {
  '.html': 'text/html; charset=utf-8',
  '.css': 'text/css; charset=utf-8',
  '.js': 'text/javascript; charset=utf-8',
  '.mjs': 'text/javascript; charset=utf-8',
  '.json': 'application/json; charset=utf-8',
  '.svg': 'image/svg+xml',
  '.png': 'image/png',
  '.jpg': 'image/jpeg',
  '.jpeg': 'image/jpeg',
  '.webp': 'image/webp',
  '.gif': 'image/gif',
  '.ico': 'image/x-icon',
  '.woff2': 'font/woff2',
  '.txt': 'text/plain; charset=utf-8',
  '.xml': 'application/xml; charset=utf-8',
}

function generate() {
  return new Promise((resolve, reject) => {
    const child = spawn('npx', ['nuxt', 'generate'], { cwd: rootDir, stdio: 'inherit', shell: true })
    child.on('exit', (code) => (code === 0 ? resolve() : reject(new Error(`nuxt generate завершился с кодом ${code}`))))
  })
}

function safePath(urlPath) {
  const decoded = decodeURIComponent(urlPath.split('?')[0])
  const file = normalize(join(publicDir, decoded))
  if (file !== publicDir && !file.startsWith(publicDir + sep)) return null
  return file
}

function resolveFile(urlPath) {
  const file = safePath(urlPath)
  if (!file) return null
  const candidates = [file]
  if (!extname(file)) {
    candidates.push(join(file, 'index.html'), `${file}.html`)
  }
  for (const candidate of candidates) {
    if (existsSync(candidate) && statSync(candidate).isFile()) return candidate
  }
  const missing = join(publicDir, '404.html')
  return existsSync(missing) ? missing : null
}

await generate()

const server = createServer((request, response) => {
  const file = resolveFile(request.url || '/')
  if (!file) {
    response.writeHead(404, { 'Content-Type': 'text/plain; charset=utf-8' })
    response.end('Страница не найдена')
    return
  }
  const missing = file.endsWith(`${sep}404.html`) && !request.url.split('?')[0].endsWith('404.html')
  response.writeHead(missing ? 404 : 200, { 'Content-Type': types[extname(file)] || 'application/octet-stream' })
  if (request.method === 'HEAD') {
    response.end()
    return
  }
  createReadStream(file).pipe(response)
})

server.listen(port, '0.0.0.0', () => {
  console.log(`Сайт открыт: http://localhost:${port}`)
  console.log(`Слушает все сетевые адреса на порту ${port}, не только localhost.`)
  console.log('Это статическая сборка. Форма заявки заработает после выгрузки на хостинг с PHP.')
})
